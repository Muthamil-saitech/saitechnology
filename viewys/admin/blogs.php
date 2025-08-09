<link rel="stylesheet" href="<?php echo assets(); ?>vendors/datatables.net-bs4/dataTables.bootstrap4.css">
<link rel="stylesheet" href="<?php echo assets(); ?>vendors/datatables.net-bs4/responsive.bootstrap.min.css">
<!-- datetimepicker -->
<link href="<?php echo assets(); ?>css/datetimepicker.css" rel="stylesheet" />
<script src="<?php echo assets(); ?>js/moment.min.js"></script>
<script src="<?php echo assets(); ?>js/bootstrap-datetimepicker.min.js"></script>
<div class="content-wrapper">
	<div class="row">
		<h4 class="card-title col-sm-6 col-form-label">Blogs</h4>
		<div class="col-sm-6">
			<a href="<?php echo site_url(ADMIN.'/blogs/add_blog'); ?>" class="btn btn-primary float-right"><i class="mdi mdi-playlist-plus"></i> Add Blog</a>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12"><?php if($this->session->flashdata('error')) admin_flash_error(); if($this->session->flashdata('success')) admin_flash_success(); $posted = $this->session->flashdata('posted'); ?></div>
	</div>
	<div class="row">
		<div class="col-lg-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-lg-3">
							<input type="text" name="published_date" id="published_date" class="form-control datepicker" placeholder="Filter By Publish Date DD-MM-YYYY" />
						</div>
						<div class="col-lg-3">
							<select class="form-control" name="blog_cat_id" id="blog_cat_id" required>
								<option value="">Filter by Blog Category</option>
								<?php if($blog_categories) { foreach($blog_categories as $category) { ?>
									<option value="<?php echo $category['blog_cat_id']; ?>"><?php echo $category['title']; ?></option>
								<?php } } ?>
							</select>
						</div>
						<div class="col-lg-3">
							<button type="button" name="filter" class="btn btn-primary mr-2" onclick="table_filter();">Filter</button>
							<button type="button" class="btn btn-light" onclick="reset();">Reset</button>
						</div>
						<div class="col-lg-3">
							<h4 class="text-right">Total Blogs : <strong class="text-primary" id="total_blogs"></strong></h4>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<div class="table-responsive mt-3">
						<table class="table table-hover table-bordered DataTable">
							<thead>
								<tr>
									<th>#</th>
									<th>Publish Date</th>
									<th>Title</th>
									<th>Blog Category</th>
									<th>Image Alt Tag</th>
									<th>Image</th>
									<th>Latest<br>Blog</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="<?php echo assets(); ?>vendors/datatables.net/jquery.dataTables.js"></script>
<script src="<?php echo assets(); ?>vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
<script src="<?php echo assets(); ?>vendors/datatables.net-bs4/dataTables.responsive.min.js"></script>
<script>
$(function() {
	$('.datepicker').datetimepicker({
		format: 'DD-MM-YYYY',
		icons: {
			next: 'mdi mdi-arrow-right',
			previous: 'mdi mdi-arrow-left'
		}
	});
	filter();
});
function filter() {
	$('.DataTable').DataTable({
		"aLengthMenu": [
			[5, 10, 15, -1],
			[5, 10, 15, "All"]
		],
		"iDisplayLength": 10,
		responsive:true,
		ordering: false,
		bStateSave: true,
		bRetrieve:true,
		serverSide: true,
		autoWidth: false,
		bAutoWidth: false,
		"ajax": {
			url :"<?php echo site_url(ADMIN.'/blogs/load_data'); ?>",
			type: "post",
			"data":function(data) {
				data.blog_cat_id = $('#blog_cat_id').val() || '';
				data.published_date = $('#published_date').val() || '';
			},
			error: function() {
				$("#datatable_processing").css("display","none");
			}
		},
		searching: true, paging: true, info: true,
		"drawCallback": function (settings) { 
			var response = settings.json;
			$('#total_blogs').html(response.total_blogs);
		},
	});
}
function delete_data(blog_id){
	if(confirm('Are you sure want to delete this record ?')) {
		window.location.href="<?php echo site_url(ADMIN.'/blogs/delete_data/') ?>"+blog_id;
	}
}
function table_filter() {
	$('.DataTable').DataTable().ajax.url('<?php echo site_url(ADMIN.'/blogs/load_data'); ?>').load();
	filter();
}
function reset(){
	$('#blog_cat_id').val('');
	$('#published_date').val('');
	$('.DataTable').DataTable().ajax.url('<?php echo site_url(ADMIN.'/blogs/load_data'); ?>').load();
}
function update_latest_status(is_latest, blog_id) {
	if(confirm('Are you sure want to change the status ?')) {
		$.ajax({
			url: '<?php echo site_url(ADMIN.'/blogs/update_latest_status'); ?>',
			type: "post",
			data: { is_latest: is_latest, blog_id:blog_id },
			success: function(response) {
				$('#is_latest_'+blog_id).val(response);
				if(response == 'N') { $('#latest_msg_'+blog_id).html('<span class="text-success">Added</span>')}
				if(response == 'Y') {  $('#latest_msg_'+blog_id).html('<span class="text-danger">Removed</span>')}
			}
		});
	} else {
		$('.DataTable').DataTable().ajax.url('<?php echo site_url(ADMIN.'/blogs/load_data'); ?>').load();
	}
}
</script>