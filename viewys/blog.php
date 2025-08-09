<style>
.paginationn {
  display: flex;
  gap: 10px;
  float: right;
  list-style-type: none;
}
.paginationn .page-item a{
  display: inline;
  color: #f5f5f5;
  background: #ff3951;
  padding: 8px 16px;
  text-align: center;
  border-radius: 5px;
  border: 1px solid #ff3951;
}
.paginationn .page-item a:hover{
  border: 1px solid #ff3951;
  background: #f5f5f5;
  color: #ff3951;
}
.paginationn .page-item a.active {
  border: 1px solid #ff3951;
  background: #f5f5f5;
  color: #ff3951;
}
</style>
<!--page header section start-->
<section class="page-header overflow-hidden position-relative bg-dark">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="display-5 fw-bold mb-0">BLOG</h1>
            </div>
        </div>
        <div class="bg-circle rounded-circle circle-shape-3 position-absolute bg-dark-light right-5"></div>
    </div>
</section>
<!--page header section end-->
<div class="ptb-80 bgc-background">
	<div class="container-xl">
		<div id="lblogs">
		</div>
	</div>
</div>
<!--blog section end-->
<script>
$(document).ready(function() {
    loadBlogs(0);
}); 
function loadBlogs(page) {
	console.log(page)
	$.ajax({
		url: "<?php echo site_url('blog/load_blogs/') ?>"+page ,
		method: "POST",
		data: { 
            csrf_test_name: '<?php echo $this->security->get_csrf_hash(); ?>', 
            page: page 
        },
		success: function(data) {
			$('#lblogs').html(data);
		},
		error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
        }
	});
}
</script>