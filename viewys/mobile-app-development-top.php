<style>
.register-form p {
	color:black!important;
}
</style>
<?php $posted_top = $this->session->flashdata('posted_'.$form_id); ?>
<?php echo form_open('mobile_app_development_company_in_india/submit_enquires', array('class' => 'register-form mt-4', 'autocomplete' => 'off', 'id' => 'mob_'.$form_id)); ?>
	<div class="row">
		<?php if($this->session->flashdata('form_id') == $form_id) { ?>
			<div class="col-sm-12">
				<?php if($this->session->flashdata('error')) flash_error(); if($this->session->flashdata('success')) flash_success(); ?>
			</div>
		 <?php } ?>
		<div class="col-sm-6">
			<div class="input-group mb-3">
				<input type="hidden" name="form_id" value="<?php if(isset($form_id)) { echo $form_id; } ?>">
				<i class="fa-solid fa-user"></i>
				<input type="text" class="form-control" placeholder="First name" aria-label="First name" name="first_name" required maxlength="126" value="<?php if(isset($posted_top['first_name'])) echo $posted_top['first_name']; ?>">
			</div>
		</div>
		<div class="col-sm-6 ">
			<div class="input-group mb-3">
			<i class="fa-solid fa-envelope"></i>
				<input type="email" class="form-control" placeholder="Email" aria-label="email" name="email" required maxlength="126" value="<?php if(isset($posted_top['email'])) echo $posted_top['email']; ?>">
			</div>
		</div>
		<div class="col-sm-6">
			<div class="input-group mb-3">
				<i class="fa-solid fa-phone"></i>
				<input type="text" class="form-control" placeholder="Mobile No" aria-label="Mobile No"  name="phone" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 43 || event.charCode === 32" required maxlength="16" value="<?php if(isset($posted_top['phone'])) echo $posted_top['phone']; ?>">
			</div>
		</div>
		<div class="col-sm-6">
			<div class="input-group mb-3">
				<i class="fa-solid fa-earth-americas"></i>
				<input type="text" class="form-control" placeholder="Country" aria-label="Country" name="country_name" required maxlength="126" value="<?php if(isset($posted_top['country_name'])) echo $posted_top['country_name']; ?>">
			</div>
		</div>
		<div class="col-12">
			<div class="input-group mb-3">
				<i class="fa-solid fa-message"></i>
				<textarea class="form-control" placeholder="Describe your Requirements" style="height: 120px" name="message" required><?php if(isset($posted_top['message'])) echo $posted_top['message']; ?></textarea>
			</div>
		</div>
		<div class="col-12">
			<button type="submit" class="btn bg-orange mt-4 d-block w-100">Let's Discuss</button>
		</div>
	</div>
<?php echo form_close(); ?>