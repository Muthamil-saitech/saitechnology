<!--page header section start-->
<?php  $title = explode(":", $row['title']); ?>
<section class="page-header overflow-hidden position-relative bg-dark">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="display-5 fw-bold mb-0"><?php if(isset($title[0])) { echo $title[0]; } ?></h1>
                <p class="lead mb-0">
				<?php 
					if(isset($title[1])) { 
						echo $title[1]; 
					} /* else { 
						$description = strip_tags($row['description']);
						if(strlen($description) > 128) { echo substr($description, 0, 128).'...'; } else { echo $description; }
					}  */
				?>
				</p>
            </div>
        </div>
        <div class="bg-circle rounded-circle circle-shape-3 position-absolute bg-dark-light right-5"></div>
    </div>
</section>
<!--page header section end-->
<!--blog details section start-->
<section class="blog-details ptb-80">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-12 pe-lg-5">
                <img src="<?php echo base_url('uploads/blogs/'.$row['image']); ?>" class="img-fluid shadow-sm mb-3">
                <div class="d-flex gap-5 my-3">
                    <div>
                        <i class="fa-regular fa-user text-orange me-1"></i>
                        <span>Sai Technologies</span>
                    </div>
                    <div>
                        <i class="fa-regular fa-calendar-days text-orange me-1"></i>
                        <span><?php /*  if(date_dfy($row['updated_time']) == false ){ echo date_dfy($row['created_time']); } else { echo date_dfy($row['updated_time']); } */  echo date_dfy($row['published_date']); ?></span>
                    </div>
                </div>
				<?php echo $row['description']; ?>
            </div>
        </div>
    </div>
</section>
<!--blog details section end-->