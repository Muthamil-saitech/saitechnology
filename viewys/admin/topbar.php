<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
  	<div class="navbar-brand-wrapper d-flex justify-content-center">
    	<div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">  
      		<a class="navbar-brand brand-logo" href="javascript:;"><img src="<?php echo frontend_assets(); ?>img/logo.svg" alt="logo"/></a>
      		<a class="navbar-brand brand-logo-mini" href="javascript:;"><img src="<?php echo frontend_assets(); ?>img/favicon.svg" alt="logo"/></a>
      		<button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
				<span class="mdi mdi-sort-variant"></span>
			</button>
		</div>  
	</div>
	<div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
		<ul class="navbar-nav navbar">
			<li class="nav-item nav-profile dropdown">
				<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
					<img src="<?php echo frontend_assets(); ?>img/favicon.svg" alt="profile"/>
					<span class="nav-profile-name"><?php echo $session_data->name; ?></span>
				</a>
				<div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
					<a href="<?php echo site_url(ADMIN.'/settings'); ?>" class="dropdown-item"><i class="mdi mdi-settings text-primary"></i>Settings</a>
					<a href="<?php echo site_url('home'); ?>" class="dropdown-item" target="_blank"><i class="mdi mdi-home text-primary"></i>Go to Website</a>
					<a href="<?php echo site_url(ADMIN.'/login/logout'); ?>" class="dropdown-item"><i class="mdi mdi-logout text-primary"></i>Logout</a>
				</div>
			</li>
		</ul>
		<button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas"><span class="mdi mdi-menu"></span></button>
	</div>
</nav>
<div class="container-fluid page-body-wrapper">