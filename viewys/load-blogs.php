<div class="row g-3">
<?php if(isset($blogs)) { foreach($blogs as $blog) { $title = explode(":", $blog['title']); ?>
	<div class="col-md-4">
		<div class="bgc-white rounded-4 padding-6 blog-card">
			<a href="<?php echo site_url('blog/'.$blog['slug']); ?>" class="link d-block rounded-4 overflow-hidden">
				<img src="<?php echo base_url('uploads/blogs/'.$blog['image']); ?>" alt="<?php echo $blog['image_alt_tag']; ?>" class="img-fluid w-100">
			</a>
			<div class="padding-top-6">
				<span class="ca-subheading d-inline-block position-relative font-weight-bold fs-14 clr-text margin-bottom-2">
					<?php echo $blog['blog_category']; ?>
				</span>
				<h6 class="heading-6">
					<a href="<?php echo site_url('blog/'.$blog['slug']); ?>" class="link d-inline-block font-weight-bold clr-text :clr-primary">
						<?php if(isset($title[0])) { echo $title[0]; } ?>
					</a>
				</h6>
				<p class="mb-0 clr-paragraph limit-2-line-text">
					<?php 
						if(isset($title[1])) { 
							echo $title[1]; 
						} else { 
							$description = strip_tags($blog['description']);
							if(strlen($description) > 128) { echo substr($description, 0, 128).'...'; } else { echo $description; }
						} 
					?>
				</p>
			</div>
		</div>
	</div>
<?php } }?>
<?php if($links != '') { ?>
	<div class="col-lg-12">
		<?php echo $links; ?>
	</div>
<?php } ?>
</div>
<script>
$(document).ready(function(){
    $(document).on("click", ".paginationn li a", function(event){
        event.preventDefault();
        var page = $(this).data('ci-pagination-page');
        loadBlogs(page);    
    });
});
</script>