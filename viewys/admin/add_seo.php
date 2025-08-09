<link rel="stylesheet" href="<?php echo assets(); ?>css/parsley.css">
<script src="<?php echo assets(); ?>js/parsley.js" type="text/javascript"></script>

<div class="content-wrapper">
	<div class="row">
		<div class="col-lg-12"><?php if($this->session->flashdata('error')) admin_flash_error(); if($this->session->flashdata('success')) admin_flash_success();  $posted = $this->session->flashdata('posted'); ?>	</div></div>
	<div class="row">
		<div class="col-md-6 offset-md-3 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title">Add Page</h4>
					<h5 class="text-right text-info">For Developer Use</h5>
					<?php echo form_open(ADMIN.'/seo_content/add', array('class' => 'forms-sample', 'data-parsley-validate' => 'true')); ?>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Page<span class="text-danger">*</span></label>
						<div class="col-sm-9">
							<input type="text" name="page" id="page" class="form-control" value="<?php if(isset($posted)) { echo $posted['page']; } ?>" maxlength="64" />
							<small class="text-danger"> Enter the Page as in function Eg: ui_ux_design_company</small>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Meta Title <span class="text-danger">*</span></label>
						<div class="col-sm-9">
							<textarea name="meta_title" id="meta_title" class="form-control" rows="4" required><?php if(isset($posted)){ echo $posted['meta_title']; } ?></textarea>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Meta Description <span class="text-danger">*</span></label>
						<div class="col-sm-9">
							<textarea name="meta_description" id="meta_description" rows="4" class="form-control" required><?php if(isset($posted)){ echo $posted['meta_description']; } ?></textarea>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Meta Keywords</label>
						<div class="col-sm-9">
							<textarea name="meta_keywords" id="meta_keywords" class="form-control" rows="4"><?php if(isset($posted)){ echo $posted['meta_keywords']; } ?></textarea>
						</div>
					</div>
					<button type="submit" class="btn btn-primary mr-2">Submit</button>
					<a href="javascript:;" onclick="cancel_page('seo_content');" class="btn btn-light">Cancel</a>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	</div>
</div>