<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
    <head>
        <!--required meta tags-->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Google tag (gtag.js) -->	<script async src="https://www.googletagmanager.com/gtag/js?id=G-6FD0BJ7EL9"></script>	<script>	  window.dataLayer = window.dataLayer || [];	  function gtag(){dataLayer.push(arguments);}	  gtag('js', new Date());	  gtag('config', 'G-6FD0BJ7EL9');	</script>
        <!--title-->
        <title>404 Page Not Found</title>
        <!--meta-->
        <meta name="description" content="">
        <meta name="keywords" content="">
        <meta name="author" content="<?php echo WEBSITE_NAME; ?>">
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" content=""/>
        <meta property="og:description" content=""/>
        <meta property="og:image" content="<?php echo frontend_assets(); ?>img/logo.svg"/>
        <meta property="og:url" content="<?php echo current_url(); ?>"/>
        <meta property="og:type" content="website"/>
        <!-- Twitter Card Meta Tags -->
        <meta property="twitter:title" content="" />
        <meta property="twitter:description" content=""/>
        <meta property="twitter:image" content="<?php echo frontend_assets(); ?>img/logo.svg"/>
        <meta property="twitter:card" content="summary_large_image"/>
        <link rel="canonical" href="<?php echo current_url(); ?>"/>
        <!--favicon icon-->
        <link rel="icon" href="<?php echo frontend_assets(); ?>img/favicon.svg" type="image/svg" sizes="16x16">
        <!--build:css-->
        <link rel="stylesheet" href="<?php echo frontend_assets(); ?>css/main.css">
        <!-- endbuild -->
        <link href="<?php echo frontend_assets(); ?>vendor/owlcarousel/css/owl.carousel.min.css" rel="stylesheet" >
        <link href="<?php echo frontend_assets(); ?>vendor/fancybox/fancybox.css" rel="stylesheet" >
        <!--custom css start-->
        <link rel="stylesheet" href="<?php echo frontend_assets(); ?>css/custom.css">
        <!--custom css end-->
        <!-- Jquery -->
        <script src="<?php echo frontend_assets(); ?>js/vendors/jquery-3.6.0.min.js"></script>
        <script src="<?php echo frontend_assets(); ?>vendor/owlcarousel/js/owl.carousel.min.js"></script>
        <script src="<?php echo frontend_assets(); ?>vendor/fancybox/fancybox.js"></script>
        <script type="text/javascript">
        Fancybox.bind('[data-fancybox="gallery"]', {
            Image: {
                zoom: false,
            },
        });
    </script>
  </head>
  <body>
	<section class="page-header overflow-hidden position-relative bg-white text-dark">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h1 class="display-5 fw-bold mb-2">Page Not Found</h1>
					<a class="btn rounded-pill bg-orange me-3" href="<?php echo site_url('/'); ?>" class="text-danger" >Go Home Page</a>
				</div>
			</div>
		</div>
	</section>
	<script src="<?php echo frontend_assets(); ?>js/vendors/bootstrap.bundle.min.js"></script>
	<script src="<?php echo frontend_assets(); ?>js/vendors/swiper-bundle.min.js"></script>
	<script src="<?php echo frontend_assets(); ?>js/vendors/jquery.magnific-popup.min.js"></script>
	<script src="<?php echo frontend_assets(); ?>js/vendors/parallax.min.js"></script>
	<script src="<?php echo frontend_assets(); ?>js/vendors/aos.js"></script>
	<script src="<?php echo frontend_assets(); ?>js/vendors/massonry.min.js"></script>
	<script src="<?php echo frontend_assets(); ?>js/app.js"></script>
	<!--endbuild-->
</body>
</html>