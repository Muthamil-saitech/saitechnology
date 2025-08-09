<?php $posted = $this->session->flashdata('posted'); ?>
<?php echo form_open('erp_software_in_chennai/sumbmit_enquires', array('class' => 'register-form mt-4', 'autocomplete' => 'off')); ?>
	<div class="row">
		<div class="col-sm-6">
			<div class="input-group mb-3">
				<input type="hidden" name="form_id" value="<?php if(isset($form_id)) { echo $form_id; } ?>">
				<input type="text" class="form-control" placeholder="First name" aria-label="First name" name="first_name" required maxlength="126" value="<?php if(isset($posted['first_name'])) echo $posted['first_name']; ?>">
			</div>
		</div>
		<div class="col-sm-6 ">
			<div class="input-group mb-3">
				<input type="email" class="form-control" placeholder="Email" aria-label="email" name="email" required maxlength="126" value="<?php if(isset($posted['email'])) echo $posted['email']; ?>">
			</div>
		</div>
		<div class="col-sm-6">
			<div class="input-group mb-3">
				<input type="text" class="form-control" placeholder="Mobile No" aria-label="Mobile No"  name="phone" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 43 || event.charCode === 32" required maxlength="16" value="<?php if(isset($posted['phone'])) echo $posted['phone']; ?>">
			</div>
		</div>
		<div class="col-sm-6">
			<div class="input-group mb-3">
				<input type="text" class="form-control" placeholder="Country" aria-label="Country" name="country_name" required maxlength="126" value="<?php if(isset($posted['country_name'])) echo $posted['country_name']; ?>">
			</div>
		</div>
		<div class="col-12">
			<div class="input-group mb-3">
				<textarea class="form-control" placeholder="Describe your Requirements" style="height: 120px" name="message" required><?php if(isset($posted['message'])) echo $posted['message']; ?></textarea>
			</div>
		</div>
		<div class="col-12">
			<button type="submit" class="btn bg-orange mt-4 d-block w-100">Let's Discuss</button>
		</div>
	</div>
<?php echo form_close(); ?>