<?php
/**
 * Template Name: Appointment Page
 */
dentcure_enqueue_page_css( 'post-1162136ef.css' );
get_header();
?>


		

<div class="dentcure-offcanvas-drawer">
	<div class="offcanvas-logo">
							<span class="site-title">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="site logo" class="has-mobile-logo">
			<img loading="lazy" width="186" height="37" src="<?php echo content_url("uploads/"); ?>2025/09/main-logo.svg" class="rt-site-logo dark-logo" alt="" decoding="async" /><img loading="lazy" width="186" height="37" src="<?php echo content_url("uploads/"); ?>2025/08/logo_light.svg" class="rt-site-logo light-logo" alt="" decoding="async" /><img loading="lazy" width="186" height="37" src="<?php echo content_url("uploads/"); ?>2025/09/main-logo.svg" class="rt-mobile-logo" alt="" decoding="async" />		</a>
					</span>
				<a class="trigger-icon trigger-off-canvas" href="#">×</a>
	</div>
		<div class="offcanvas-about offcanvas-address">
		<label>About Us</label>		<p>Manage and streamline operations across multiple locations, sales channels, and to has improve efficiency and your line.</p>	</div>
		<nav class="offcanvas-navigation" role="navigation">
		<div class="menu-primary-menu-container"><ul id="menu-primary-menu-1" class="menu"><li class="menu-item menu-item-home"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li class="menu-item menu-item-has-children dropdown mega-menu services-mega-menu"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="dropdown-toggle" data-toggle="dropdown">Services <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu depth_0"><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">General Dentistry <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Checkup</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Fillings</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Tooth Extraction</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Root Canal Treatment</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Toothache Treatment</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Cosmetic Dentistry <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Teeth Whitening</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Porcelain Veneers</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Composite Bonding</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Smile Makeover</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Tooth Reshaping</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Gap Closure</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Orthodontics <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Metal Braces</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Ceramic Braces</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Clear Aligners</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Retainers</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Kids Braces</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Pediatric Dentistry <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Kids Dental Checkups</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Fluoride Treatment for Kids</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Sealants for Kids</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Space Maintainers</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Restorative Dentistry <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Fillings</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Crowns</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Bridges</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Implants</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dentures</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Oral Surgery <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Wisdom Tooth Removal</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Tooth Extractions</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Surgical Tooth Extraction</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Gum Surgery</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Preventive Dentistry <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Routine Checkup</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Cleaning</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Sealants</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Fluoride Treatment</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Oral Cancer Screening</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Oral Hygiene Plan</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Periodontics <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Gum Disease Treatment</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Deep Cleaning</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Gum Recession Treatment</a></li></ul></li><li class="menu-item menu-item-has-children dropdown dropdown-submenu"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Emergency Dentistry <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu sub-menu depth_1"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Emergency Toothache Treatment</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Broken Tooth Repair</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Same-Day Emergency Visit</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Knocked-Out Tooth Treatment</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Dental Abscess Treatment</a></li></ul></li></ul></li><li class="menu-item menu-item-has-children dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Pages <b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b></a><ul class="dropdown-menu depth_0"><li class="menu-item"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/case-study/' ) ); ?>">Case Study</a></li></ul></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/appointment/' ) ); ?>">Appointment</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li><li class="menu-item"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li></ul></div></nav><!-- .dentcure-navigation -->

	<div class="offcanvas-address">
					<label>Contact Info</label>			<ul class="offcanvas-info">
									<li><i class="icon-rt-location-4"></i>57 Park Ave, New York
 </li>
									<li><i class="icon-rt-phone-2"></i><a href="tel:+123-7767-8989">+123-7767-8989</a> </li>
									<li><i class="icon-rt-email"></i><a href="mailto:info@gmail.com">info@gmail.com</a> </li>
									<li><i class="icon-rt-development-service"></i>https://example.com</li>
							</ul>
		
					<div class="offcanvas-social-icon">
							<a target="_blank" href="#" aria-label="social link">
				<span  class='rticon-facebook'><svg xmlns="http://www.w3.org/2000/svg" height="16" width="10" viewBox="0 0 320 512"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg></span>			</a>
						<a target="_blank" href="#" aria-label="social link">
				<span  class='rticon-twitter'><svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg></span>			</a>
						<a target="_blank" href="#" aria-label="social link">
				<span  class='rticon-linkedin'><svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path d="M100.3 448H7.4V148.9h92.9zM53.8 108.1C24.1 108.1 0 83.5 0 53.8a53.8 53.8 0 0 1 107.6 0c0 29.7-24.1 54.3-53.8 54.3zM447.9 448h-92.7V302.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V448h-92.8V148.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V448z"/></svg></span>			</a>
						<a target="_blank" href="#" aria-label="social link">
				<span  class='rticon-youtube'><svg xmlns="http://www.w3.org/2000/svg" height="16" width="18" viewBox="0 0 576 512"><path d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z"/></svg></span>			</a>
						</div>
			</div>

</div><!-- .container -->

<div class="dentcure-body-overlay"></div>

        <div id="header-search" class="header-search">
            <div class="header-search-wrap">
                <button type="button" aria-label="close button" class="close">×</button>
                <form method="get" class="header-search-form" action="https://www.radiustheme.com/demo/wordpress/themes/dentcure/">
                    <input type="search" value="" name="s" placeholder="Type your search........">
                    <button type="submit" aria-label="submit button" class="search-btn"><i class="icon-rt-search"></i></button>
                </form>
            </div>
        </div>

		
    <div id="content" class="site-content">
		
<div class="dentcure-breadcrumb-wrapper has-bg no-color banner-dark">
	<span class="banner-image" style="background-image:url(<?php echo content_url("uploads/"); ?>2025/08/breadcumb-scaled.webp);background-position: center center;background-attachment: scroll;background-repeat: no-repeat;background-size: cover;"></span>
	<div class="container d-flex flex-column align-items-center">
									<h1 class="entry-title">Appointment</h1>
										<div class="breadcrumb-area"><div class="entry-breadcrumb"><span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to Dentcure." href="https://www.radiustheme.com/demo/wordpress/themes/dentcure" class="home" ><span property="name">Dentcure</span></a><meta property="position" content="1"></span><span class="dvdr"><i class="icon-rt-user-datalist-feature"></i></span><span property="itemListElement" typeof="ListItem"><span property="name" class="post post-page current-item">Appointment</span><meta property="url" content="https://www.radiustheme.com/demo/wordpress/themes/dentcure/appointment/"><meta property="position" content="2"></span></div></div>			</div>
</div>
		<div data-elementor-type="wp-page" data-elementor-id="11621" class="elementor elementor-11621">
				<div class="elementor-element elementor-element-94c1f6e e-flex e-con-boxed rt-parallax-bg-no e-con e-parent" data-id="94c1f6e" data-element_type="container" data-e-type="container">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-11b12cb e-con-full e-flex rt-parallax-bg-no e-con e-child" data-id="11b12cb" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-3c75da7 e-con-full sidebar-sticky e-flex rt-parallax-bg-no e-con e-child" data-id="3c75da7" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-205b852 e-con-full animated-slow e-flex rt-parallax-bg-no elementor-invisible e-con e-child" data-id="205b852" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeInUp&quot;}">
				<div class="elementor-element elementor-element-a7723e7 elementor-invisible elementor-widget elementor-widget-rt-title" data-id="a7723e7" data-element_type="widget" data-e-type="widget" data-widget_type="rt-title.default">
				<div class="elementor-widget-container">
					<div class="section-title-wrapper ">
	<div class="title-inner-wrapper ah-headline">
        		<!--Top Sub Title-->
		
		<!--Main Title-->
		        <div class="wow-off fadeInUp" data-wow-delay="400ms" data-wow-duration="1200ms">
            <h2 class="main-title title-gradient-animation  line-shape has-animation middle ">We always take care of 
your smile &amp; Self Confident                            </h2>
        </div>
        
        <!--Description-->
        
	        </div>
</div>				</div>
				</div>
				<div class="elementor-element elementor-element-e82239b elementor-invisible elementor-widget elementor-widget-rt-info-box" data-id="e82239b" data-element_type="widget" data-e-type="widget" data-widget_type="rt-info-box.default">
				<div class="elementor-widget-container">
					
<div class="rt-info-box rt-info-layout-2" data-parallax='{"y" : , "x" : }'>
    <div class="info-box wow-off fadeInUp" data-wow-delay="200ms" data-wow-duration="1200ms">
		            <div class="info-icon-holder icon-holder">
                <div class="info-icon">
		            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.9725 19C13.7947 19 13.617 19 13.4281 18.9778C12.4947 18.9 11.4836 18.6444 10.417 18.2111C8.49474 17.4222 6.57252 16.1333 5.2614 14.7667C3.87252 13.4444 2.58363 11.5222 1.79474 9.58889C1.3614 8.52222 1.10585 7.51111 1.02807 6.57778C0.939182 5.48889 1.10585 4.54444 1.52807 3.76667C1.61696 3.6 1.72807 3.45556 1.8614 3.32222L3.61696 1.56667C3.98363 1.2 4.45029 1 4.97252 1C5.53918 1 6.01696 1.22222 6.37252 1.61111L8.63918 4.06667C9.33918 4.82222 9.31696 5.98889 8.59474 6.72222L7.12807 8.18889C7.00585 8.32222 6.95029 8.46667 6.97252 8.65555C7.11696 9.61111 7.61696 10.5333 8.50585 11.4667C9.4614 12.3778 10.3836 12.8889 11.3392 13.0222H11.3836C11.5947 13.0222 11.7058 12.9667 11.8058 12.8667L13.2725 11.4C13.6392 11.0333 14.117 10.8333 14.6281 10.8333C15.1058 10.8333 15.5725 11.0111 15.9281 11.3444L18.3836 13.6111C18.7725 13.9778 18.9836 14.4444 18.9947 14.9778C19.0058 15.5111 18.8058 15.9889 18.4392 16.3667L16.6836 18.1333C16.5503 18.2667 16.4058 18.3778 16.2392 18.4667C15.5947 18.8111 14.8392 18.9889 13.9725 18.9889V19ZM4.97252 2.37778C4.81696 2.37778 4.70585 2.42222 4.59474 2.53333L2.83918 4.3C2.83918 4.3 2.77252 4.36667 2.75029 4.42222C1.43918 6.86667 3.91696 11.5667 6.20585 13.7444C8.01696 15.6444 11.4503 17.6333 13.9725 17.6333C14.6058 17.6333 15.1503 17.5111 15.5947 17.2667C15.6503 17.2333 15.6836 17.2111 15.717 17.1778L17.4836 15.4222C17.5947 15.3111 17.6503 15.1889 17.6392 15.0333C17.6281 14.8778 17.5836 14.7556 17.4725 14.6444L15.017 12.3778C14.917 12.2889 14.7836 12.2333 14.6503 12.2333C14.5058 12.2333 14.3725 12.2889 14.2725 12.3889L12.8058 13.8556C12.4392 14.2222 11.9725 14.4222 11.4614 14.4222C11.3614 14.4222 11.2614 14.4222 11.1614 14.4C9.91696 14.2111 8.75029 13.5889 7.60585 12.5C6.43918 11.2778 5.81696 10.1111 5.63918 8.86667C5.55029 8.25556 5.73918 7.66667 6.17252 7.23333L7.63918 5.76667C7.83918 5.55556 7.85029 5.23333 7.65029 5.02222L5.37252 2.55556C5.2614 2.43333 5.15029 2.38889 4.98363 2.38889V2.27778L4.97252 2.38889V2.37778Z" fill="white"></path></svg>                </div>
            </div>
		
        <div class="info-content-holder">
			            <h3 class="info-title"><a >Hot Line Number:</a></h3>
	                                    <div class="content-holder"><p>+945 888 8889</p></div>
                                </div>
    </div>
</div>				</div>
				</div>
				<div class="elementor-element elementor-element-468dbe1 elementor-invisible elementor-widget elementor-widget-rt-info-box" data-id="468dbe1" data-element_type="widget" data-e-type="widget" data-widget_type="rt-info-box.default">
				<div class="elementor-widget-container">
					
<div class="rt-info-box rt-info-layout-2" data-parallax='{"y" : , "x" : }'>
    <div class="info-box wow-off fadeInUp" data-wow-delay="200ms" data-wow-duration="1200ms">
		            <div class="info-icon-holder icon-holder">
                <div class="info-icon">
		            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M9.64 19.28C4.32 19.28 0 14.95 0 9.64C0 4.33 4.32 0 9.64 0C14.96 0 19.28 4.32 19.28 9.64C19.28 14.96 14.96 19.28 9.64 19.28ZM9.64 1.5C5.15 1.5 1.5 5.15 1.5 9.64C1.5 14.13 5.15 17.78 9.64 17.78C14.13 17.78 17.78 14.13 17.78 9.64C17.78 5.15 14.13 1.5 9.64 1.5ZM13.19 12.17C13.08 12.17 12.96 12.14 12.86 12.09L9.31 10.31C9.06 10.18 8.9 9.92 8.9 9.64V4.31C8.9 3.9 9.24 3.56 9.65 3.56C10.06 3.56 10.4 3.9 10.4 4.31V9.18L13.54 10.75C13.91 10.94 14.06 11.39 13.87 11.76C13.74 12.02 13.47 12.17 13.2 12.17H13.19Z" fill="white"></path></svg>                </div>
            </div>
		
        <div class="info-content-holder">
			            <h3 class="info-title"><a >Monday To Friday</a></h3>
	                                    <div class="content-holder"><p>09:00am - 08:00pm</p></div>
                                </div>
    </div>
</div>				</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-781a71f e-con-full e-flex rt-parallax-bg-no e-con e-child" data-id="781a71f" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4761e63 e-con-full e-flex rt-parallax-bg-no e-con e-child" data-id="4761e63" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-c32a003 elementor-invisible elementor-widget elementor-widget-rt-title" data-id="c32a003" data-element_type="widget" data-e-type="widget" data-widget_type="rt-title.default">
				<div class="elementor-widget-container">
					<div class="section-title-wrapper ">
	<div class="title-inner-wrapper ah-headline">
        		<!--Top Sub Title-->
		
		<!--Main Title-->
		        <div class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1200ms">
            <h2 class="main-title title-gradient-animation no no middle center">Book your dental visit online with Dentcure                            </h2>
        </div>
        
        <!--Description-->
                    <div class="description wow fadeInUp" data-wow-delay="600ms" data-wow-duration="1200ms"><p>Fill out the form below to request your dental appointment. We’ll confirm your time and send you a reminder.</p></div>
        
	        </div>
</div>				</div>
				</div>
				<div class="elementor-element elementor-element-785a663 fluentform-widget-submit-button-custom elementor-widget elementor-widget-fluent-form-widget" data-id="785a663" data-element_type="widget" data-e-type="widget" data-widget_type="fluent-form-widget.default">
				<div class="elementor-widget-container">
					
            <div class="fluentform-widget-wrapper fluentform-widget-align-default">

            
            <div class='fluentform ff-default fluentform_wrapper_8 ffs_default_wrap'><form data-form_id="8" id="fluentform_8" class="frm-fluent-form fluent_form_8 ff-el-form-top ff_form_instance_8_1 ff-form-loading ffs_default" data-form_instance="ff_form_instance_8_1" method="POST" ><fieldset  style="border: none!important;margin: 0!important;padding: 0!important;background-color: transparent!important;box-shadow: none!important;outline: none!important; min-inline-size: 100%;">
                    <legend class="ff_screen_reader_title" style="display: block; margin: 0!important;padding: 0!important;height: 0!important;text-indent: -999999px;width: 0!important;overflow:hidden;">Book an appointment Three</legend><input type='hidden' name='__fluent_form_embded_post_id' value='11621' /><input type="hidden" id="_fluentform_8_fluentformnonce" name="_fluentform_8_fluentformnonce" value="283e94b1a1" /><input type="hidden" name="_wp_http_referer" value="/demo/wordpress/themes/dentcure/appointment/" /><div data-name="ff_cn_id_1"  class='ff-t-container ff-column-container ff_columns_total_2 '><div class='ff-t-cell ff-t-column-1' style='flex-basis: 50.2%;'><div class='ff-el-group ff-el-form-hide_label'><div class="ff-el-input--label ff-el-is-required asterisk-right"><label for='ff_8_input_text' id='label_ff_8_input_text' aria-label="Text Input">Text Input</label></div><div class='ff-el-input--content'><input type="text" name="input_text" class="ff-el-form-control" placeholder="Enter Your Name" data-name="input_text" id="ff_8_input_text"  aria-invalid="false" aria-required=true></div></div></div><div class='ff-t-cell ff-t-column-2' style='flex-basis: 49.8%;'><div class='ff-el-group ff-el-form-hide_label'><div class="ff-el-input--label asterisk-right"><label for='ff_8_email' id='label_ff_8_email' aria-label="Email">Email</label></div><div class='ff-el-input--content'><input type="email" name="email" id="ff_8_email" class="ff-el-form-control" placeholder="E-mail" data-name="email"  aria-invalid="false" aria-required=false></div></div></div></div><div data-name="ff_cn_id_2"  class='ff-t-container ff-column-container ff_columns_total_2 '><div class='ff-t-cell ff-t-column-1' style='flex-basis: 50.2%;'><div class='ff-el-group ff-el-form-hide_label'><div class="ff-el-input--label asterisk-right"><label for='ff_8_input_text_3' id='label_ff_8_input_text_3' aria-label="Text Input">Text Input</label></div><div class='ff-el-input--content'><input type="text" name="input_text_3" class="ff-el-form-control" placeholder="Phone" data-name="input_text_3" id="ff_8_input_text_3"  aria-invalid="false" aria-required=false></div></div></div><div class='ff-t-cell ff-t-column-2' style='flex-basis: 49.8%;'><div class='ff-el-group ff-el-form-hide_label'><div class="ff-el-input--label asterisk-right"><label for='ff_8_dropdown_1' id='label_ff_8_dropdown_1' aria-label="Dropdown">Dropdown</label></div><div class='ff-el-input--content'><select name="dropdown_1" id="ff_8_dropdown_1" class="ff-el-form-control" data-name="dropdown_1" data-calc_value="0"  aria-invalid="false" aria-required="false" aria-labelledby="label_ff_8_dropdown_1"><option value="">Select Department</option><option value="Gynaecology"  >Gynaecology</option><option value="Cardiology"  >Cardiology</option><option value="Orthopaedics"  >Orthopaedics</option><option value="Medicine"  >Medicine</option></select></div></div></div></div><div data-name="ff_cn_id_3"  class='ff-t-container ff-column-container ff_columns_total_2 '><div class='ff-t-cell ff-t-column-1' style='flex-basis: 50.2%;'><div class='ff-el-group ff-el-form-hide_label'><div class="ff-el-input--label asterisk-right"><label for='ff_8_datetime' id='label_ff_8_datetime' aria-label="Date / Time">Date / Time</label></div><div class='ff-el-input--content'><input  aria-label='Date / Time Use arrow keys to navigate dates. Press enter to select a date.'  aria-haspopup='dialog' data-type-datepicker data-format='d/m/Y' type="text" name="datetime" id="ff_8_datetime" class="ff-el-form-control ff-el-datepicker" placeholder="dd/mm/yyyy" data-name="datetime"  aria-invalid='false' aria-required=false></div></div></div><div class='ff-t-cell ff-t-column-2' style='flex-basis: 49.8%;'><div class='ff-el-group ff-el-form-hide_label'><div class="ff-el-input--label asterisk-right"><label for='ff_8_input_text_2' id='label_ff_8_input_text_2' aria-label="Text Input">Text Input</label></div><div class='ff-el-input--content'><input type="text" name="input_text_2" class="ff-el-form-control" placeholder="Select Time" data-name="input_text_2" id="ff_8_input_text_2"  aria-invalid="false" aria-required=false></div></div></div></div><div class='ff-el-group ff-el-form-hide_label'><div class="ff-el-input--label asterisk-right"><label for='ff_8_description' id='label_ff_8_description' aria-label="Comments">Comments</label></div><div class='ff-el-input--content'><textarea aria-required="false" aria-labelledby="label_ff_8_description" name="description" id="ff_8_description" class="ff-el-form-control" placeholder="Comments" rows="3" cols="2" data-name="description" ></textarea></div></div><div class='ff-el-group ff-text-left ff_submit_btn_wrapper'><button type="submit" class="ff-btn ff-btn-submit ff-btn-md ff_btn_style"  aria-label="Appointment Now">Appointment Now</button></div></fieldset></form><div id='fluentform_8_errors' class='ff-errors-in-stack ff_form_instance_8_1 ff-form-loading_errors ff_form_instance_8_1_errors'></div></div>            <script>
                window.fluent_form_ff_form_instance_8_1 = {"id":"8","ajaxUrl":"https:\/\/www.radiustheme.com\/demo\/wordpress\/themes\/dentcure\/wp-admin\/admin-ajax.php","settings":{"layout":{"labelPlacement":"top","asteriskPlacement":"asterisk-right","helpMessagePlacement":"with_label","errorMessagePlacement":"inline","cssClassName":""},"restrictions":{"denyEmptySubmission":{"enabled":false}}},"form_instance":"ff_form_instance_8_1","form_id_selector":"fluentform_8","rules":{"input_text":{"required":{"value":true,"message":"This field is required","global_message":"This field is required","global":true}},"email":{"required":{"value":false,"message":"This field is required","global_message":"This field is required","global":true},"email":{"value":true,"message":"This field must contain a valid email","global_message":"This field must contain a valid email","global":true}},"input_text_3":{"required":{"value":false,"message":"This field is required","global_message":"This field is required","global":true}},"dropdown_1":{"required":{"value":false,"message":"This field is required","global_message":"This field is required","global":true}},"datetime":{"required":{"value":false,"message":"This field is required","global_message":"This field is required","global":true}},"input_text_2":{"required":{"value":false,"message":"This field is required","global_message":"This field is required","global":true}},"description":{"required":{"value":false,"message":"This field is required","global_message":"This field is required","global":true}}},"debounce_time":300,"file_upload_settings":[]};
                            </script>
                        </div>

            				</div>
				</div>
				</div>
				</div>
				</div>
					</div>
				</div>
				</div>
		
</div><!-- #content -->

        
<?php get_footer(); ?>
