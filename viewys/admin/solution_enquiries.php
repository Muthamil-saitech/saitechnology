<link rel="stylesheet" href="<?php echo assets(); ?>vendors/datatables.net-bs4/dataTables.bootstrap4.css">
<link rel="stylesheet" href="<?php echo assets(); ?>vendors/datatables.net-bs4/responsive.bootstrap.min.css">
<div class="content-wrapper">
	<div class="row">
		<h4 class="card-title col-sm-6 col-form-label">Solutions</h4>
	</div>
	<div class="row">
		<div class="col-lg-12"><?php if($this->session->flashdata('error')) admin_flash_error(); if($this->session->flashdata('success')) admin_flash_success(); ?></div>
		<div class="col-lg-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<h4 class="text-right">
						Total Solution Enquiries : <strong class="text-primary" id="total_enquiries"></strong><br>
					</h4>
					<hr>
					<div class="table-responsive mt-3">
						<table class="table table-hover table-bordered DataTable">
							<thead>
								<tr>
									<th>#</th>
									<th>Solution</th>
									<th>Name</th>
									<th>Email</th>
									<th>Phone</th>
									<th>Project Description</th>
									<th>Country</th>
									<th>Delete</th>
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
			url :"<?php echo site_url(ADMIN.'/solution_enquiries/load_data'); ?>",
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
			$('#total_enquiries').html(response.total_enquiries);
		},
	});
}
function delete_data(sol_id){
	if(confirm('Are you sure want to delete this record ?')) {
		window.location.href="<?php echo site_url(ADMIN.'/solution_enquiries/delete_data/') ?>"+sol_id;
	}
}

</script>