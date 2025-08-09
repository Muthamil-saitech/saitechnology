<div class="content-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<?php if($this->session->flashdata('error')) admin_flash_error(); if($this->session->flashdata('success')) admin_flash_success();  $posted = $this->session->flashdata('posted'); ?>
		</div>
		<div class="col-md-6 offset-md-3 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title">Update My Account</h4>
					<?php echo form_open(ADMIN.'/settings/update', array('class' => 'forms-sample')); ?>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Name</label>
						<div class="col-sm-9">
							<input type="hidden" name="user_id" readonly class="form-control" value="<?php if(isset($row)) echo $row['user_id']; ?>" />
							<input type="text" class="form-control" name="name" placeholder="Name" value="<?php if(isset($posted)) {echo $posted['name']; } else { if(isset($row)) { echo $row['name']; } }?>"  maxlength="128" required />
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Email</label>
						<div class="col-sm-9">
							<input type="email" class="form-control" name="email" placeholder="Email" value="<?php if(isset($posted)) {echo $posted['email']; } else { if(isset($row)) { echo $row['email']; } } ?>" maxlength="128" required />
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Password</label>
						<div class="col-sm-9">
							<input type="password" class="form-control" name="password" placeholder="Password" value="<?php //if(isset($row)) echo $row['password']; ?>" maxlength="32" required />
						</div>
					</div>
					<button type="submit" class="btn btn-primary mr-2">Submit</button>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	</div>
</div>