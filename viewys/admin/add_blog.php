<!--Parsley-->
<link rel="stylesheet" href="<?php echo assets(); ?>css/parsley.css">
<script src="<?php echo assets(); ?>js/parsley.js" type="text/javascript"></script>
<!-- Summernote -->
<link rel="stylesheet" href="<?php echo assets(); ?>plugins/summernote/dist/summernote-bs4.css">
<script src="<?php echo assets(); ?>plugins/summernote/dist/summernote-bs4.js" type="text/javascript"></script>
<!-- datetimepicker -->
<link href="<?php echo assets(); ?>css/datetimepicker.css" rel="stylesheet" />
<script src="<?php echo assets(); ?>js/moment.min.js"></script>
<script src="<?php echo assets(); ?>js/bootstrap-datetimepicker.min.js"></script>
<div class="content-wrapper">	<div class="row">		<div class="col-lg-12"><?php if($this->session->flashdata('error')) admin_flash_error(); if($this->session->flashdata('success')) admin_flash_success();  $posted = $this->session->flashdata('posted'); ?>	</div></div>
	<div class="row">
		<div class="col-md-8 offset-md-2 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?php if(isset($row)) { echo 'Edit'; } else  { echo 'Add'; } ?> Blog</h4>
					<?php echo form_open_multipart(ADMIN.'/blogs/add', array('class' => 'forms-sample', 'data-parsley-validate' => 'true')); ?>
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">Title <span class="text-danger">*</span></label>
						<div class="col-sm-10">
							<input type="hidden" name="blog_id" readonly class="form-control" value="<?php if(isset($row)) echo $row['blog_id']; ?>" />
							<input type="text" name="title" id="title" class="form-control" value="<?php if(isset($posted)) {echo $posted['title']; } else { if(isset($row)) { echo $row['title']; } } ?>"  maxlength="128" required />						</div>
					</div>					<div class="form-group row">						<label class="col-sm-2 col-form-label">Blog Category <span class="text-danger">*</span></label>						<div class="col-sm-10">
							<select class="form-control" name="blog_cat_id" id="blog_cat_id" required>
								<option value="">----Select----</option>
								<?php if($blog_categories) { foreach($blog_categories as $category) { ?>
									<option value="<?php echo $category['blog_cat_id']; ?>" <?php if(isset($posted)) { if($posted['blog_cat_id'] == $category['blog_cat_id']) echo 'selected'; } else if(isset($row)) { if($row['blog_cat_id']==$category['blog_cat_id']) echo 'selected'; } ?>><?php echo $category['title']; ?></option>
								<?php } } ?>
							</select>													</div>					</div>
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">Image <span class="text-danger">*</span></label>
						<div class="col-sm-6">
							<input type="file" name="image" id="image" accept=".jpg,.png,.jpeg" <?php if(isset($row)) { if($row['image'] == '') { echo 'required'; } } else { echo 'required'; } ?> />
						</div>
						<div class="col-sm-4">
							<?php if(isset($row) && $row['image'] != '') { ?>
								<input type="hidden" name="old_image" readonly value="<?php  echo $row['image'];  ?>" />
								<img src="<?php  echo base_url('uploads/blogs/'.$row['image']);  ?>" class="img-fluid" alt="Image">
							<?php } ?>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">Image Alt Tag <span class="text-danger">*</span></label>
						<div class="col-sm-10">
							<input type="text" name="image_alt_tag" id="image_alt_tag" class="form-control" value="<?php if(isset($posted)) {echo $posted['image_alt_tag']; } else { if(isset($row)) { echo $row['image_alt_tag']; } } ?>"  maxlength="128" required />
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">Description <span class="text-danger">*</span></label>
						<div class="col-sm-10">
							<textarea name="description" id="description" class="form-control-sm summernote" rows="4" required ><?php  if(isset($posted)){ echo $posted['description']; }  else { if(isset($row)) { echo $row['description']; } } ?></textarea>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">Publish Date<span class="text-danger">*</span></label>
						<div class="col-sm-10">
							<input type="text" name="published_date" id="published_date" class="form-control datepicker" placeholder="DD-MM-YYYY" required value="<?php if(isset($posted)) { echo date_dmy($posted['published_date']); } elseif(isset($row)) { echo date_dmy($row['published_date']); } else { echo date('d-m-Y'); } ?>" />
						</div>
					</div>
					<button type="submit" class="btn btn-primary mr-2">Submit</button>
					<a href="javascript:;" onclick="cancel_page('blogs');" class="btn btn-light">Cancel</a>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
$(document).ready(function() {
	$('.summernote').summernote({
        height: 300,
    });
	$('.datepicker').datetimepicker({
		format: 'DD-MM-YYYY',
		icons: {
			next: 'mdi mdi-arrow-right',
			previous: 'mdi mdi-arrow-left'
		}
	});
});
</script>