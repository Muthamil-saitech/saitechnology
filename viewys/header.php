<?php $seo_content = $this->db->query("select meta_title, meta_description, meta_keywords FROM seo_content WHERE page = '".$page."'")->row_array();
if(isset($seo_content) && $seo_content['meta_title'] != '') {
	$meta_title = $seo_content['meta_title'];
}
else {
	$meta_title =  ucwords(str_replace('_',' ',$page)).' - '.WEBSITE_NAME; 
} ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
    <head>
        <!--required meta tags-->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Google tag (gtag.js) -->	<script async src="https://www.googletagmanager.com/gtag/js?id=G-6FD0BJ7EL9"></script>	<script>	  window.dataLayer = window.dataLayer || [];	  function gtag(){dataLayer.push(arguments);}	  gtag('js', new Date());	  gtag('config', 'G-6FD0BJ7EL9');	</script>
        <!--title-->
        <title><?php echo $meta_title; ?></title>
        <!--meta-->
        <meta name="description" content="<?php if(isset($seo_content)) echo $seo_content['meta_description']; ?>">
        <meta name="keywords" content="<?php if(isset($seo_content)) echo $seo_content['meta_keywords']; ?>">
        <meta name="author" content="<?php echo WEBSITE_NAME; ?>">
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" content="<?php echo $meta_title; ?>"/>
        <meta property="og:description" content="<?php if(isset($seo_content)) echo $seo_content['meta_description']; ?>"/>
        <meta property="og:image" content="<?php echo frontend_assets(); ?>img/logo.svg"/>
        <meta property="og:url" content="<?php echo current_url(); ?>"/>
        <meta property="og:type" content="website"/>
        <!-- Twitter Card Meta Tags -->
        <meta property="twitter:title" content="<?php echo $meta_title; ?>"/>
        <meta property="twitter:description" content="<?php if(isset($seo_content)) echo $seo_content['meta_description']; ?>"/>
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
  <!--Start of Tawk.to Script--><script type="text/javascript">var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();(function(){var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];s1.async=true;s1.src='https://embed.tawk.to/64dc9f3c94cf5d49dc6ab2cd/1h7uss1sf';s1.charset='UTF-8';s1.setAttribute('crossorigin','*');s0.parentNode.insertBefore(s1,s0);})();</script><!--End of Tawk.to Script-->
<!-- Default Statcounter code for Sai Technologieshttps://www.saitechnologies.in/ --><script type="text/javascript">var sc_project=12910461; var sc_invisible=1; var sc_security="3a91a7b2"; </script><script type="text/javascript"src="https://www.statcounter.com/counter/counter.js" async></script><noscript><div class="statcounter"><a title="Web Analytics"href="https://statcounter.com/" target="_blank"><img class="statcounter"src="https://c.statcounter.com/12910461/0/3a91a7b2/1/" alt="Web Analytics"referrerPolicy="no-referrer-when-downgrade"></a></div></noscript><!-- End of Statcounter Code -->
    <!--preloader start-->
    <div id="preloader" class="bg-light-subtle">
      <div class="preloader-wrap">
        <img src="<?php echo frontend_assets(); ?>img/favicon.svg" alt="logo" class="img-fluid preloader-icon">
        <div class="loading-bar"></div>
      </div>
    </div>
    <!--preloader end-->
    <!--main content wrapper start-->
    <div class="main-wrapper">
    <!--header section start-->
    <!--header start-->
    <header class="main-header w-100">
      <nav class="navbar navbar-expand-xl navbar-light sticky-header">
        <div class="container d-flex align-items-center justify-content-lg-between position-relative">
          <a href="<?php echo site_url(); ?>" class="navbar-brand d-flex align-items-center mb-md-0 text-decoration-none">
				  <img src="<?php echo frontend_assets(); ?>img/logo.svg" alt="logo" class="img-fluid logo" />
          </a>
          <a class="navbar-toggler position-absolute right-0 border-0" href="#offcanvasWithBackdrop" role="button">
          <i
            class="flaticon-menu"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasWithBackdrop"
            aria-controls="offcanvasWithBackdrop"
            ></i>
          </a>
          <div class="clearfix"></div>
          <div class="collapse navbar-collapse justify-content-center">
            <ul class="nav col-12 col-md-auto justify-content-center main-menu">
              <li class="nav-item">
                <a class="nav-link <?php if($page == 'home'){  echo 'active'; }?>" href="<?php echo site_url(); ?>" >Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?php if($page == 'about'){  echo 'active'; } ?>" href="<?php echo site_url('about'); ?>" >About</a>
              </li>
              <li><a href="<?php echo site_url('portfolio'); ?>" class="nav-link <?php if($page == 'portfolio'){  echo 'active'; } ?>">Portfolio</a></li>
              <li class="dropdown">
                <a href="javascript:;" class="nav-link dropdown-toggle <?php if($this->uri->segment(1) == 'services'){  echo 'active'; } ?>">Services</a>
                <div class="dropdown-menu border-0 rounded-custom shadow py-0 bg-white">
                  <div class="dropdown-grid rounded-custom width-full-3">
                    <div class="dropdown-grid-item bg-white radius-left-side">
                      <a href="<?php echo site_url('services/ui-ux-design-company'); ?>" class="dropdown-link">
                        <div class="drop-title">UI/UX</div>
                      </a>
					            <a href="<?php echo site_url('services/website-design-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Website Design & Development</div>
                      </a>
					  <a href="<?php echo site_url('services/web-application-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Web Application Development</div>
                      </a>
					  <a href="<?php echo site_url('services/mobile-application-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Mobile Application Development</div>
                      </a>
					    <a href="<?php echo site_url('services/enterprise-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Enterprise App Development</div>
                      </a>
					  <a href="<?php echo site_url('services/iot-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">IoT App Development</div>
                      </a>
					  <a href="<?php echo site_url('services/on-demand-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">On-Demand App Development</div>
                      </a>
					  <a href="<?php echo site_url('services/web-mobile-business-consultation-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Business Consultation (Web & Mobile)</div>
                      </a>
					  <a href="<?php echo site_url('services/hire-dedicated-developers'); ?>" class="dropdown-link">
                        <div class="drop-title">Hire Dedicated Developers</div>
                      </a>
					  <a href="<?php echo site_url('services/digital-marketing-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Digital Marketing</div>
                      </a>
					  <a href="<?php echo site_url('services/managed-services-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Managed Services</div>
                      </a>
                    </div>
                  </div>
                </div>
              </li>
			  <li class="dropdown">
                <a href="javascript:;" class="nav-link dropdown-toggle <?php if($this->uri->segment(1) == 'solutions'){  echo 'active'; } ?>">Solutions</a>
                <div class="dropdown-menu border-0 rounded-custom shadow py-0 bg-white">
                  <div class="dropdown-grid rounded-custom width-full-3">
                    <div class="dropdown-grid-item bg-white radius-left-side">
                    <a href="<?php echo site_url('solutions/ai-powered-video-analytics-security-solutions-for-business'); ?>" class="dropdown-link">
                        <div class="drop-title">Gen AI Video Solutions</div>
                      </a>
					  <a href="<?php echo site_url('solutions/ecommerce-solutions-web-mobile-company'); ?>" class="dropdown-link">
                        <div class="drop-title">eCommerce Solutions</div>
                      </a>
					  <a href="<?php echo site_url('solutions/hr-operations-apps-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">HR Operations Apps</div>
                      </a>
					  <a href="<?php echo site_url('solutions/power-plant-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Power Plant Management</div>
                      </a>
					  <a href="<?php echo site_url('solutions/real-estate-operations-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Real Estate Operations Management</div>
                      </a>
					  <a href="<?php echo site_url('solutions/alumni-operations-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Alumni Management</div>
                      </a>
					  <a href="<?php echo site_url('solutions/opticals-inventory-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Opticals Inventory</div>
                      </a>
					  <a href="<?php echo site_url('solutions/custom-crm-product-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">CRM Development</div>
                      </a>
					  <a href="<?php echo site_url('solutions/weaving-solutions-product-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Weaving Solutions</div>
                      </a>
					  <a href="<?php echo site_url('solutions/taxi-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Taxi Operations</div>
                      </a>
					  <a href="<?php echo site_url('solutions/food-delivery-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Food Delivery</div>
                      </a>
					  <a href="<?php echo site_url('solutions/laundry-operations-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Laundry Operations</div>
                      </a>
					  <a href="<?php echo site_url('solutions/healthcare-operations-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Healthcare Operations</div>
                      </a>
                      <a href="<?php echo site_url('solutions/fintech-product-solutions-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">FinTech Solutions</div>
                      </a>                       
                  	</div>
                  </div>
                </div>
              </li>
              <li><a href="<?php echo site_url('blog'); ?>" class="nav-link <?php if($this->uri->segment(1) == 'blog'){  echo 'active'; } ?>">Blog</a></li>
            </ul>
          </div>
          <div class="action-btns text-end me-5 me-lg-0 d-none d-md-block d-lg-block">
            <a href="<?php echo site_url('contact'); ?>" class="btn rounded-pill bg-orange me-3">Free Consultation </a>
          </div>
        </div>
      </nav>
      <!--offcanvas menu start-->
      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasWithBackdrop">
        <div class="offcanvas-header d-flex align-items-center mt-4">
          <a href="<?php echo site_url(); ?>" class="d-flex align-items-center mb-md-0 text-decoration-none">
          <img src="<?php echo frontend_assets(); ?>img/logo.svg" alt="logo" class="img-fluid logo ps-2" />
          </a>
          <button type="button" class="close-btn text-danger" data-bs-dismiss="offcanvas" aria-label="Close">
          <i class="flaticon-cancel"></i>
          </button>
        </div>
        <div class="offcanvas-body">
          <ul class="nav col-12 col-md-auto justify-content-center main-menu">
					<li class="nav-item">
                <a class="nav-link" href="<?php echo site_url(); ?>" >Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo site_url('about'); ?>" >About</a>
              </li>
              <li><a href="<?php echo site_url('portfolio'); ?>" class="nav-link">Portfolio</a></li>
              <li class="dropdown">
                <a href="javascript:;" class="nav-link dropdown-toggle">Services</a>
                <div class="dropdown-menu border-0 rounded-custom shadow py-0 bg-white">
                  <div class="dropdown-grid rounded-custom width-full-3">
                    <div class="dropdown-grid-item bg-white radius-left-side">
                       <a href="<?php echo site_url('services/ui-ux-design-company'); ?>" class="dropdown-link">
                        <div class="drop-title">UI/UX</div>
                      </a>
					  <a href="<?php echo site_url('services/website-design-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Website Design & Development</div>
                      </a>
					  <a href="<?php echo site_url('services/web-application-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Web Application Development</div>
                      </a>
					  <a href="<?php echo site_url('services/mobile-application-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Mobile Application Development</div>
                      </a>
					    <a href="<?php echo site_url('services/enterprise-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Enterprise App Development</div>
                      </a>
					  <a href="<?php echo site_url('services/iot-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">IoT App Development</div>
                      </a>
					  <a href="<?php echo site_url('services/on-demand-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">On-Demand App Development</div>
                      </a>
					  <a href="<?php echo site_url('services/web-mobile-business-consultation-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Business Consultation (Web & Mobile)</div>
                      </a>
					  <a href="<?php echo site_url('services/hire-dedicated-developers'); ?>" class="dropdown-link">
                        <div class="drop-title">Hire Dedicated Developers</div>
                      </a>
					  <a href="<?php echo site_url('services/digital-marketing-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Digital Marketing</div>
                      </a>
					  <a href="<?php echo site_url('services/managed-services-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Managed Services</div>
                      </a>
                    </div>
                  </div>
                </div>
              </li>
							<li class="dropdown">
                <a href="javascript:;" class="nav-link dropdown-toggle">Solutions</a>
                <div class="dropdown-menu border-0 rounded-custom shadow py-0 bg-white">
                  <div class="dropdown-grid rounded-custom width-full-3">
                    <div class="dropdown-grid-item bg-white radius-left-side">
                    <a href="<?php echo site_url('solutions/ai-powered-video-analytics-security-solutions-for-business'); ?>" class="dropdown-link">
                        <div class="drop-title">Gen AI Video Solutions</div>
                      </a>
                      <a href="<?php echo site_url('solutions/ecommerce-solutions-web-mobile-company'); ?>" class="dropdown-link">
                        <div class="drop-title">eCommerce Solutions</div>
                      </a>
					  <a href="<?php echo site_url('solutions/hr-operations-apps-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">HR Operations Apps</div>
                      </a>
					  <a href="<?php echo site_url('solutions/power-plant-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Power Plant Management</div>
                      </a>
					  <a href="<?php echo site_url('solutions/real-estate-operations-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Real Estate Operations Management</div>
                      </a>
					  <a href="<?php echo site_url('solutions/alumni-operations-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Alumni Management</div>
                      </a>
					  <a href="<?php echo site_url('solutions/opticals-inventory-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Opticals Inventory</div>
                      </a>
					  <a href="<?php echo site_url('solutions/custom-crm-product-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">CRM Development</div>
                      </a>
					  <a href="<?php echo site_url('solutions/weaving-solutions-product-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Weaving Solutions</div>
                      </a>
					  <a href="<?php echo site_url('solutions/taxi-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Taxi Operations</div>
                      </a>
					  <a href="<?php echo site_url('solutions/food-delivery-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Food Delivery</div>
                      </a>
					  <a href="<?php echo site_url('solutions/laundry-operations-app-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Laundry Operations</div>
                      </a>
					  <a href="<?php echo site_url('solutions/healthcare-operations-management-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">Healthcare Operations</div>
                      </a>
                      <a href="<?php echo site_url('solutions/fintech-product-solutions-development-company'); ?>" class="dropdown-link">
                        <div class="drop-title">FinTech Solutions</div>
                      </a>
                      
                  	</div>
                  </div>
                </div>
              </li>
              <li><a href="<?php echo site_url('blog'); ?>" class="nav-link">Blog</a></li>
          </ul>
          <div class="action-btns mt-4">
            <a href="<?php echo site_url('contact'); ?>" class="btn rounded-pill bg-orange me-3">Free Consultation </a>
          </div>
        </div>
      </div>
      <!--offcanvas menu end-->
    </header>
    <!--header end-->
    <!--header section end-->