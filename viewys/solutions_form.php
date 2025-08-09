<style>
.register-form p {
	color:black!important;
}
</style>
<div class="row align-items-center justify-content-between" id="solutions-form-bottom">
    <div class="col-lg-6 col-md-12">
        <h2 class="text-white">Start Your <span class="text-main">Project</span> with Us</h2>
        <p>Thank you for considering Sai Technologies for your IT needs. We are committed to providing top-notch services and innovative solutions to help your business thrive in the digital landscape. Whether you're looking for IT consultation or require specific services, we're here to assist you. Please fill out the form to schedule a consultation with our experts. We'll get in touch with you promptly to discuss your requirements and tailor a solution that best fits your needs.</p>
        <h6>Our Commitment:</h6>
        <p class="mb-1">Expertise: Our team of experienced professionals brings a wealth of expertise in various IT domains.</p>
        <p class="mb-1">Tailored Solutions: We understand that each business is unique. Our solutions are customized to meet your specific goals and challenges.</p>
        <p class="mb-1">Cutting-Edge Technology: Stay ahead with the latest in technology. We leverage cutting-edge solutions to keep your business competitive.</p>
        <p class="mb-1">Timely Support: From consultation to implementation and ongoing support, we ensure timely and reliable assistance.</p>
        <p class="mb-1">We look forward to the opportunity to work with you and contribute to the success of your business.</p>
    </div>
    <div class="col-lg-6 col-md-12">
      <div class="register-wrap p-5 bg-white shadow rounded-custom">
        <h3 class="fw-medium">Book a Free Consultation</h3>
        <?php $posted_bottom = $this->session->flashdata('posted_'.$form_id); ?>
        <?php echo form_open('solutions/request_project', array('class' => 'register-form mt-4', 'autocomplete' => 'off')); ?>
          <div class="row">
            <?php if($this->session->flashdata('form_id') == $form_id) { ?>
            <div class="col-sm-12">
              <?php if($this->session->flashdata('error')) flash_error(); if($this->session->flashdata('success')) flash_success(); ?>
            </div>
            <?php } ?>
            <div class="col-sm-6">
              <div class="input-group mb-3">
				<input type="hidden" name="page" value="<?php if(isset($page)) { echo $page; } ?>">
        <input type="hidden" name="form_id" value="<?php if(isset($form_id)) { echo $form_id; } ?>">
                <input type="text" class="form-control" placeholder="Name" aria-label="First name" name="first_name" required maxlength="126" value="<?php if(isset($posted_bottom['first_name'])) echo $posted_bottom['first_name']; ?>">
              </div>
            </div>
            <div class="col-sm-6 ">
              <div class="input-group mb-3">
                <input type="email" class="form-control" placeholder="Email" aria-label="email" name="email" required maxlength="126" value="<?php if(isset($posted_bottom['email'])) echo $posted_bottom['email']; ?>">
              </div>
            </div>
            <div class="col-sm-6">
              <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Mobile No" aria-label="Mobile No"  name="phone" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 43 || event.charCode === 32" required maxlength="16" value="<?php if(isset($posted_bottom['phone'])) echo $posted_bottom['phone']; ?>">
              </div>
            </div>
            <div class="col-sm-6">
              <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Country" aria-label="Country" name="country_name"  required maxlength="126" value="<?php if(isset($posted_bottom['country_name'])) echo $posted_bottom['country_name']; ?>">
              </div>
            </div>
            <div class="col-12">
              <div class="input-group mb-3">
                <textarea class="form-control" placeholder="Describe your Requirements" style="height: 120px" name="message" required><?php if(isset($posted_bottom['message'])) echo $posted_bottom['message']; ?></textarea>
              </div>
            </div>
            <div class="col-12">
              <button type="submit" class="btn bg-orange mt-4 d-block w-100">Let’s Discuss</button>
            </div>
          </div>
        <?php echo form_close(); ?>
      </div>
    </div>
</div>        