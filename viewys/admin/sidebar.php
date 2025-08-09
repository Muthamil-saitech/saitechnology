<nav class="sidebar sidebar-offcanvas" id="sidebar">
	<ul class="nav">
  		<li class="nav-item <?php if($page_name=='dashboard') echo 'active'; ?>">
    		<a class="nav-link" href="<?php echo site_url(ADMIN.'/dashboard'); ?>">
	      		<i class="mdi mdi-home menu-icon"></i>
    	  		<span class="menu-title">Dashboard</span>
    		</a>
  		</li>
		<li class="nav-item <?php if($page_name=='seo_content' || $page_name=='edit_seo' || $page_name=='add_seo') echo 'active'; ?>">
    		<a class="nav-link" href="<?php echo site_url(ADMIN.'/seo_content'); ?>">
	      		<i class="mdi mdi-search-web menu-icon"></i>
    	  		<span class="menu-title">SEO Content</span>
    		</a>
  		</li>
		<li class="nav-item <?php if($page_name=='service_enquiries') echo 'active'; ?>">
    		<a class="nav-link" href="<?php echo site_url(ADMIN.'/service_enquiries'); ?>">
	      		<i class="mdi mdi-format-list-bulleted menu-icon"></i>
    	  		<span class="menu-title">Services</span>
    		</a>
  		</li>
		<li class="nav-item <?php if($page_name=='solution_enquiries') echo 'active'; ?>">
    		<a class="nav-link" href="<?php echo site_url(ADMIN.'/solution_enquiries'); ?>">
	      		<i class="mdi mdi-format-list-bulleted menu-icon"></i>
    	  		<span class="menu-title">Solutions</span>
    		</a>
  		</li>
		<li class="nav-item <?php if($page_name=='erp_software_enquiries') echo 'active'; ?>">
    		<a class="nav-link" href="<?php echo site_url(ADMIN.'/erp_software_enquiries'); ?>">
	      		<i class="mdi mdi-format-list-bulleted menu-icon"></i>
    	  		<span class="menu-title">ERP Software</span>
    		</a>
  		</li>
		<li class="nav-item">
			<a class="nav-link" data-toggle="collapse" href="#ui-cx-basic" aria-expanded="false" aria-controls="ui-cx-basic">
				<i class="mdi mdi-circle-outline menu-icon"></i>
				<span class="menu-title">Blog</span><i class="menu-arrow"></i>
			</a>
			<div class="collapse <?php if($page_name=='blog_categories' || $page_name=='blogs' || $page_name=='add_blog' || $page_name=='edit_blog') echo 'show'; ?>" id="ui-cx-basic">
				<ul class="nav flex-column sub-menu">
					<li class="nav-item"><a class="nav-link <?php if($page_name=='blog_categories') echo 'active'; ?>" href="<?php echo site_url(ADMIN.'/blog_categories'); ?>">Blog Categories</a></li>
					<li class="nav-item"><a class="nav-link <?php if($page_name=='blogs' || $page_name=='add_blog' || $page_name=='edit_blog') echo 'active'; ?>" href="<?php echo site_url(ADMIN.'/blogs'); ?>">Blogs</a></li>
				</ul>

			</div>

		</li>
		<li class="nav-item <?php if($page_name=='contact_enquiries') echo 'active'; ?>">
    		<a class="nav-link" href="<?php echo site_url(ADMIN.'/contact_enquiries'); ?>">
	      		<i class="mdi mdi-comment-processing-outline menu-icon"></i>
    	  		<span class="menu-title">Contact Enquiries</span>
    		</a>
  		</li>	</ul>
</nav>
<!-- main-panel starts -->
<div class="main-panel">