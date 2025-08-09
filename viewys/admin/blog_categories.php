<link rel="stylesheet" href="<?php echo assets(); ?>vendors/datatables.net-bs4/dataTables.bootstrap4.css">
<link rel="stylesheet" href="<?php echo assets(); ?>vendors/datatables.net-bs4/responsive.bootstrap.min.css">
<link rel="stylesheet" href="<?php echo assets(); ?>css/parsley.css">
<script src="<?php echo assets(); ?>js/parsley.js" type="text/javascript"></script>
<div class="content-wrapper">
	<div class="row">
		<h4 class="card-title col-sm-6 col-form-label">Blog Categories</h4>
	</div>
	<div class="row">
		<div class="col-lg-12"><?php if($this->session->flashdata('error')) admin_flash_error(); if($this->session->flashdata('success')) admin_flash_success(); $posted = $this->session->flashdata('posted'); ?></div>
	</div>
	<div class="row">
		<div class="col-lg-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<?php echo form_open(ADMIN.'/blog_categories/add', array('class' => 'forms-sample', 'data-parsley-validate' => 'true')); ?>
					<div class="row">
						<div class="col-lg-2 text-right"><label class="form-label-sm">Blog Category: <span class="text-danger">*</span></label></div>
						<div class="col-lg-3">
							<input type="text" name="title" id="title" placeholder="Enter Blog Category" class="form-control" value="<?php if(isset($posted)) { echo $posted['title']; } ?>" maxlength="128"  required />
							<input type="hidden" name="blog_cat_id" id="blog_cat_id" value="<?php if(isset($posted)) { echo $posted['blog_cat_id']; } ?>" class="form-control"  readonly />
						</div>
						<div class="col-lg-3 text-right">
							<button type="submit" id="blog_category_btn" class="btn <?php if(isset($posted['blog_cat_id']) && $posted['blog_cat_id'] != '') { echo 'btn-success'; } else { echo 'btn-primary'; } ?> mr-2"><?php if(isset($posted['blog_cat_id']) && $posted['blog_cat_id'] != '') { echo 'Edit'; } else { echo 'Add'; } ?></button>
							<a href="javascript:;" onclick="cancel_page('blog_categories');" class="btn btn-light">Reset</a>
						</div>
						<div class="col-lg-4">
							<h4 class="text-right">Total Blog Categories : <strong class="text-primary" id="total_blog_categories"></strong></h4>
						</div>
					</div>
					<?php echo form_close(); ?>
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
									<th>Blog Category</th>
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
			url :"<?php echo site_url(ADMIN.'/blog_categories/load_data'); ?>",
			type: "post",
			"data":function(data) {
			},
			error: function() {
				$("#datatable_processing").css("display","none");
			}
		},
		searching: true, paging: true, info: true,
		"drawCallback": function (settings) { 
			var response = settings.json;
			$('#total_blog_categories').html(response.total_blog_categories);
		},
	});
}
function edit_data(blog_cat_id, title){
	$("html, body").animate({ scrollTop: 0 }, "slow");
	$('#title').val(title);
	$('#title').focus();
	$('#blog_cat_id').val(blog_cat_id);
	$('#blog_category_btn').text('Edit');
	$("#blog_category_btn").removeClass("btn-primary").addClass("btn-success");
}
function delete_data(blog_cat_id){
	if(confirm('Are you sure want to delete this record ?')) {
		window.location.href="<?php echo site_url(ADMIN.'/blog_categories/delete_data/') ?>"+blog_cat_id;
	}
}
</script>