<style>.dashboard-tabs a { text-decoration:none; color:inherit; } .table_chart th,.table_chart td { padding : 5px; } </style>
<div class="content-wrapper">
	<div class="row">
		<div class="col-md-12 grid-margin">
			<div class="d-flex justify-content-between flex-wrap">
				<div class="d-flex align-items-end flex-wrap">
					<div class="mr-md-3 mr-xl-5">
						<h2>Welcome back, <?php echo $session_data->name; ?></h2>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-4 grid-margin stretch-card">
			<div class="card">
				<div class="card-body dashboard-tabs p-0">
					<div class="col-md-12 d-flex border-md-right align-items-center justify-content-center p-3">
						<i class="mdi mdi-format-list-bulleted mr-3 icon-lg text-primary"></i>
						<a href="<?php  echo site_url(ADMIN.'/service_enquiries'); ?>">
						<div class="d-flex flex-column align-items-center justify-content-around">
							<small class="mb-1 text-muted">Total Service Enquiries</small>
							<h5 class="mr-2 mb-0" id="total_service_enquiries"><?php echo $total_service_enquiries; ?></h5>
						</div>
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4 grid-margin stretch-card">
			<div class="card">
				<div class="card-body dashboard-tabs p-0">
					<div class="col-md-12 d-flex border-md-right align-items-center justify-content-center p-3">
						<i class="mdi mdi-format-list-bulleted mr-3 icon-lg text-success"></i>
						<a href="<?php echo site_url(ADMIN.'/solution_enquiries'); ?>">
						<div class="d-flex flex-column align-items-center justify-content-around">
							<small class="mb-1 text-muted">Total Solution Enquiries</small>
							<h5 class="mr-2 mb-0" id="total_solution_enquiries"><?php echo $total_solution_enquiries; ?></h5>
						</div>
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4 grid-margin stretch-card">
			<div class="card">
				<div class="card-body dashboard-tabs p-0">
					<div class="col-md-12 d-flex border-md-right align-items-center justify-content-center p-3">
						<i class="mdi mdi-account-multiple mr-3 icon-lg text-danger"></i>
						<a href="<?php echo site_url(ADMIN.'/contact_enquiries'); ?>">
						<div class="d-flex flex-column align-items-center justify-content-around">
							<small class="mb-1 text-muted">Total Contact Enquiries</small>
							<h5 class="mr-2 mb-0" id="total_contact_enquiries"><?php echo $total_contact_enquiries; ?></h5>
						</div>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>