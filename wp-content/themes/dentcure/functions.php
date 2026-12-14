<?php
/**
 * Dentcure theme functions.
 */

define( 'DENTCURE_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/acf-fields.php';

function dentcure_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	add_theme_support( 'automatic-feed-links' );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'dentcure' ),
	) );
}
add_action( 'after_setup_theme', 'dentcure_setup' );

function dentcure_enqueue_assets() {
	$theme_uri = get_template_directory_uri();

	// Fonts
	wp_enqueue_style( 'dentcure-gfonts', 'https://fonts.googleapis.com/css?family=Outfit:100,200,300,400,500,600,700,800,900&display=fallback', array(), null );

	// Elementor container/grid framework (compiled, static — no plugin required)
	wp_enqueue_style( 'dentcure-elementor-frontend', $theme_uri . '/assets/vendor/elementor/css/frontend.minae82.css', array(), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-heading', $theme_uri . '/assets/vendor/elementor/css/widget-heading.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-icon-box', $theme_uri . '/assets/vendor/elementor/css/widget-icon-box.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-icon-list', $theme_uri . '/assets/vendor/elementor/css/widget-icon-list.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-image', $theme_uri . '/assets/vendor/elementor/css/widget-image.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-divider', $theme_uri . '/assets/vendor/elementor/css/widget-divider.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-social', $theme_uri . '/assets/vendor/elementor/css/widget-social-icons.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-accordion', $theme_uri . '/assets/vendor/elementor/css/widget-nested-accordion.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-elementor-maps', $theme_uri . '/assets/vendor/elementor/css/widget-google_maps.minae82.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );

	// Icon font
	wp_enqueue_style( 'dentcure-fontello', $theme_uri . '/assets/vendor/fontello5152.css', array(), DENTCURE_VERSION );

	// Vendor libs
	wp_enqueue_style( 'dentcure-animate', $theme_uri . '/assets/css/animate8a54.css', array(), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-swiper', $theme_uri . '/assets/css/swiper.min8a54.css', array(), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-magnific-popup', $theme_uri . '/assets/css/magnific-popup8a54.css', array(), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-beer-slider', $theme_uri . '/assets/css/beer-slider8a54.css', array(), DENTCURE_VERSION );

	// Global kit + header + footer (Elementor-generated, always present)
	wp_enqueue_style( 'dentcure-kit', content_url( 'uploads/elementor/css/post-63f25.css' ), array(), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-header-css', content_url( 'uploads/elementor/css/post-1123f25.css' ), array(), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-footer-css', content_url( 'uploads/elementor/css/post-12953f25.css' ), array(), DENTCURE_VERSION );

	// Main theme stylesheet (loaded last so it can override component defaults)
	wp_enqueue_style( 'dentcure-style', $theme_uri . '/assets/css/style8a54.css', array( 'dentcure-elementor-frontend' ), DENTCURE_VERSION );
	wp_enqueue_style( 'dentcure-style-root', get_stylesheet_uri(), array( 'dentcure-style' ), DENTCURE_VERSION );

	// Design tokens (colors, fonts, container width) that style8a54.css depends on via CSS custom properties.
	$dentcure_tokens = ':root{--rt-primary-color: #003378;--rt-secondary-color: #0097ff;--rt-tertiary-color: #304476;--rt-body-bg-color: #ffffff;--rt-body-color: #304476;--rt-border-color: #D7E5ED;--rt-title-color: #00278D;--rt-button-color: #ffffff;--rt-button-text-color: #00030C;--rt-meta-color: #304476;--rt-meta-light: #b2c2c0;--rt-gray10: #f1f1f1;--rt-gray20: #E6F3FA;--rt-body-rgb: 48, 68, 118;--rt-title-rgb: 0, 39, 141;--rt-primary-rgb: 0, 51, 120;--rt-secondary-rgb: 0, 151, 255;--rt-tertiary-rgb: 48, 68, 118;--rt-container-width: 1310px;}body{color: #304476;}:root{--rt-body-font: \'Outfit\', sans-serif;;--rt-heading-font: \'Outfit\', sans-serif;--rt-menu-font: \'Outfit\', sans-serif;}body{font-family: \'Outfit\', sans-serif;font-size: 16px;line-height: 28px;font-weight: 400;}.site-header{font-family: \'Outfit\', sans-serif;}.dentcure-navigation ul li a{font-size: 15px;line-height: 22px;font-weight: 600;}.h1,.h2,.h3,.h4,.h5,.h6,h1,h2,h3,h4,h5,h6{font-family: \'Outfit\', sans-serif;font-weight: 600;}body .main-header-section{border-bottom: none;}body .dentcure-breadcrumb-wrapper{border-bottom: none;}';
	wp_add_inline_style( 'dentcure-style', $dentcure_tokens );

	// Keep the primary nav from being flex-squeezed into wrapping across two lines.
	wp_add_inline_style( 'dentcure-style', '.elementor-element-351efd0{flex-shrink:0 !important;} .elementor-element-6b1495d{flex-shrink:0 !important;} .dentcure-navigation ul.dentcure-navbar > li{white-space:nowrap;}' );

	// Scripts
	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'dentcure-wow', $theme_uri . '/assets/js/wow.min8a54.js', array( 'jquery' ), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-appear', $theme_uri . '/assets/js/appear8a54.js', array( 'jquery' ), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-counterup', $theme_uri . '/assets/js/counterup8a54.js', array( 'jquery' ), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-waypoints', $theme_uri . '/assets/js/waypoints8a54.js', array( 'jquery' ), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-nice-select', $theme_uri . '/assets/js/nice-select8a54.js', array( 'jquery' ), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-swiper', $theme_uri . '/assets/js/swiper.min8a54.js', array(), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-magnific-popup', $theme_uri . '/assets/js/magnific-popup8a54.js', array( 'jquery' ), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-beer-slider', $theme_uri . '/assets/js/beer-slider8a54.js', array(), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-headroom', $theme_uri . '/assets/js/headroom8a54.js', array(), DENTCURE_VERSION, true );
	wp_enqueue_script( 'dentcure-scripts', $theme_uri . '/assets/js/scripts8a54.js', array( 'jquery' ), DENTCURE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'dentcure_enqueue_assets' );

/**
 * Enqueue a page's own Elementor-generated CSS (unique per page).
 */
function dentcure_enqueue_page_css( $filename ) {
	wp_enqueue_style( 'dentcure-page-css', content_url( 'uploads/elementor/css/' . $filename ), array(), DENTCURE_VERSION );
}

/**
 * Service Category taxonomy + Service custom post type
 * (powers the dynamic Services mega menu).
 */
function dentcure_register_services() {
	register_taxonomy( 'service_category', 'service', array(
		'labels' => array(
			'name'          => __( 'Service Categories', 'dentcure' ),
			'singular_name' => __( 'Service Category', 'dentcure' ),
		),
		'hierarchical'      => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'public'            => true,
		'rewrite'           => array( 'slug' => 'service-category' ),
	) );

	register_post_type( 'service', array(
		'labels' => array(
			'name'          => __( 'Services', 'dentcure' ),
			'singular_name' => __( 'Service', 'dentcure' ),
			'add_new_item'  => __( 'Add New Service', 'dentcure' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-heart',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'rewrite'      => array( 'slug' => 'service' ),
	) );

	register_post_type( 'doctor', array(
		'labels' => array(
			'name'          => __( 'Doctors', 'dentcure' ),
			'singular_name' => __( 'Doctor', 'dentcure' ),
			'add_new_item'  => __( 'Add New Doctor', 'dentcure' ),
		),
		'public'       => true,
		'has_archive'  => 'doctors',
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-businessperson',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'doctor' ),
	) );
}
add_action( 'init', 'dentcure_register_services' );

/**
 * Permalink helper used by the homepage team section.
 */
function dentcure_doctor_url( $slug ) {
	$doctor = get_page_by_path( $slug, OBJECT, 'doctor' );
	return $doctor ? get_permalink( $doctor ) : home_url( '/doctor/' . $slug . '/' );
}

/**
 * Build the Services mega-menu markup from service_category terms + their service posts.
 */
function dentcure_services_mega_menu() {
	$caret = '<b class="caret"><svg width="10" height="10" viewBox="0 0 10 10" fill="#575757" xmlns="http://www.w3.org/2000/svg"><path d="M9.78571 2.21429C9.5 1.92857 9.07143 1.92857 8.78571 2.21429L5 6L1.21429 2.21429C0.928571 1.92857 0.5 1.92857 0.214286 2.21429C-0.0714286 2.5 -0.0714286 2.92857 0.214286 3.21429L4.5 7.5C4.64286 7.64286 4.85714 7.71429 5 7.71429C5.14286 7.71429 5.35714 7.64286 5.5 7.5L9.78571 3.21429C10.0714 2.92857 10.0714 2.5 9.78571 2.21429Z"/></svg></b>';

	$terms = get_terms( array(
		'taxonomy'   => 'service_category',
		'hide_empty' => false,
		'orderby'    => 'term_order',
	) );

	$services_page = get_page_by_path( 'services' );
	$services_url  = $services_page ? get_permalink( $services_page ) : home_url( '/services/' );

	$out  = '<li class="menu-item menu-item-has-children dropdown mega-menu services-mega-menu">';
	$out .= '<a href="' . esc_url( $services_url ) . '" class="dropdown-toggle" data-toggle="dropdown">Services ' . $caret . '</a>';
	$out .= '<ul class="dropdown-menu depth_0">';

	if ( ! is_wp_error( $terms ) && $terms ) {
		foreach ( $terms as $term ) {
			$posts = get_posts( array(
				'post_type'      => 'service',
				'posts_per_page' => -1,
				'tax_query'      => array( array(
					'taxonomy' => 'service_category',
					'field'    => 'term_id',
					'terms'    => $term->term_id,
				) ),
			) );
			$out .= '<li class="menu-item menu-item-has-children dropdown dropdown-submenu">';
			$out .= '<a href="#" class="dropdown-toggle" data-toggle="dropdown">' . esc_html( $term->name ) . ' ' . $caret . '</a>';
			$out .= '<ul class="dropdown-menu sub-menu depth_1">';
			foreach ( $posts as $p ) {
				$out .= '<li class="menu-item"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
			}
			$out .= '</ul></li>';
		}
	}

	$out .= '</ul></li>';
	return $out;
}

/**
 * Seed the 9 service categories + subservices as real content, once.
 */
function dentcure_seed_services() {
	if ( get_option( 'dentcure_services_seeded_v3' ) ) {
		return;
	}

	$data = array(
		'General Dentistry'      => array( 'Dental Checkup', 'Dental Fillings', 'Tooth Extraction', 'Root Canal Treatment', 'Toothache Treatment' ),
		'Cosmetic Dentistry'     => array( 'Teeth Whitening', 'Porcelain Veneers', 'Composite Bonding', 'Smile Makeover', 'Tooth Reshaping', 'Gap Closure' ),
		'Orthodontics'           => array( 'Metal Braces', 'Ceramic Braces', 'Clear Aligners', 'Retainers', 'Kids Braces' ),
		'Pediatric Dentistry'    => array( 'Kids Dental Checkups', 'Fluoride Treatment for Kids', 'Dental Sealants for Kids', 'Space Maintainers' ),
		'Restorative Dentistry'  => array( 'Dental Fillings', 'Dental Crowns', 'Dental Bridges', 'Dental Implants', 'Dentures' ),
		'Oral Surgery'           => array( 'Wisdom Tooth Removal', 'Tooth Extractions', 'Surgical Tooth Extraction', 'Gum Surgery' ),
		'Preventive Dentistry'   => array( 'Routine Checkup', 'Dental Cleaning', 'Dental Sealants', 'Fluoride Treatment', 'Oral Cancer Screening', 'Oral Hygiene Plan' ),
		'Periodontics'           => array( 'Gum Disease Treatment', 'Deep Cleaning', 'Gum Recession Treatment' ),
		'Emergency Dentistry'    => array( 'Emergency Toothache Treatment', 'Broken Tooth Repair', 'Same-Day Emergency Visit', 'Knocked-Out Tooth Treatment', 'Dental Abscess Treatment' ),
	);

	foreach ( $data as $cat_name => $services ) {
		$term = term_exists( $cat_name, 'service_category' );
		if ( ! $term ) {
			$term = wp_insert_term( $cat_name, 'service_category' );
		}
		if ( is_wp_error( $term ) ) {
			continue;
		}
		$term_id = is_array( $term ) ? $term['term_id'] : $term;

		foreach ( $services as $service_name ) {
			$content = sprintf(
				"<p>%s is one of the dental care services we offer at Dentcure. Our experienced team combines modern equipment with a gentle, patient-first approach so every visit is comfortable and effective.</p><p>During your visit, our dentists will assess your needs, walk you through the treatment plan, and make sure you understand every step before we begin. We use the latest techniques to keep your smile healthy, functional and confident.</p><p>Ready to book your %s appointment? Get in touch with our team today.</p>",
				esc_html( $service_name ),
				esc_html( $service_name )
			);

			// match by title AND category, so services that share a name across
			// two categories (e.g. "Dental Fillings") become distinct posts.
			$existing_posts = get_posts( array(
				'post_type'      => 'service',
				'title'          => $service_name,
				'posts_per_page' => -1,
				'tax_query'      => array( array(
					'taxonomy' => 'service_category',
					'field'    => 'term_id',
					'terms'    => $term_id,
				) ),
			) );
			if ( $existing_posts ) {
				wp_update_post( array( 'ID' => $existing_posts[0]->ID, 'post_content' => $content ) );
				continue;
			}
			$post_id = wp_insert_post( array(
				'post_title'   => $service_name,
				'post_name'    => sanitize_title( $service_name . '-' . $cat_name ),
				'post_type'    => 'service',
				'post_status'  => 'publish',
				'post_content' => $content,
			) );
			if ( $post_id && ! is_wp_error( $post_id ) ) {
				wp_set_object_terms( $post_id, (int) $term_id, 'service_category' );
			}
		}
	}

	update_option( 'dentcure_services_seeded_v3', 1 );
}
add_action( 'init', 'dentcure_seed_services', 20 );

/**
 * Seed the 14 doctor profiles.
 */
function dentcure_seed_doctors() {
	if ( get_option( 'dentcure_doctors_seeded' ) ) {
		return;
	}

	$doctors = array(
		array( 'slug' => 'dr-james-andrews', 'name' => 'Dr. James Ray', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctors_6.webp' ),
		array( 'slug' => 'dr-john-mikay', 'name' => 'Dr. John Mikay', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctors_8.webp' ),
		array( 'slug' => 'dr-johora-roy', 'name' => 'Dr. Johora Roy', 'designation' => 'Pediatrics', 'image' => '2025/08/doctor_2.jpg' ),
		array( 'slug' => 'dr-mark-willy', 'name' => 'Dr. Mark Willy', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctors_7.webp' ),
		array( 'slug' => 'dr-mehmet-oz', 'name' => 'Dr. Mehmet Oz', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctor_1.jpg' ),
		array( 'slug' => 'dr-nadim-kamal', 'name' => 'Dr. Nadim Kamal', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctor-3.jpg' ),
		array( 'slug' => 'dr-nadim-kamal-2', 'name' => 'Dr. Nadim Kamal', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctor-3.jpg' ),
		array( 'slug' => 'dr-paul-farmer', 'name' => 'Dr. Paul Farmer', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctor_2.jpg' ),
		array( 'slug' => 'dr-rihana-roy-2', 'name' => 'Dr. Rihana Roy', 'designation' => 'Neurology', 'image' => '2025/08/doctors_5.webp' ),
		array( 'slug' => 'dr-robert-smith-2', 'name' => 'Dr. Robert Smith', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctor_1.jpg' ),
		array( 'slug' => 'dr-steven-roy', 'name' => 'Dr. Steven Roy', 'designation' => 'Dental Assistant', 'image' => '2025/08/doctor-3.jpg' ),
		array( 'slug' => 'dr-tina-rahman-2', 'name' => 'Dr. Tina Rahman', 'designation' => 'Neurology', 'image' => '2025/08/doctor__4.jpg' ),
		array( 'slug' => 'dr-vivek-murthy', 'name' => 'Dr. Vivek Murthy', 'designation' => 'Neurology', 'image' => '2025/08/doctor__4.jpg' ),
		array( 'slug' => 'dr-zinia-zara', 'name' => 'Dr. Zinia Zara', 'designation' => 'Neurology', 'image' => '2025/08/doctor__4.jpg' ),
	);

	$bio  = '<h4>Qualified dental care specialist with over 20 years of combined clinical experience.</h4>';
	$bio .= '<p>Objectively focused on patient-first care, our team works closely with every patient to build a treatment plan that fits their needs, budget and schedule.</p>';

	foreach ( $doctors as $doc ) {
		$existing = get_page_by_path( $doc['slug'], OBJECT, 'doctor' );
		$post_id  = $existing ? $existing->ID : null;

		if ( ! $post_id ) {
			$post_id = wp_insert_post( array(
				'post_title'   => $doc['name'],
				'post_name'    => $doc['slug'],
				'post_type'    => 'doctor',
				'post_status'  => 'publish',
				'post_content' => $bio,
			) );
		}
		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, '_doctor_designation', $doc['designation'] );

		if ( ! has_post_thumbnail( $post_id ) ) {
			$image_url = content_url( 'uploads/' . $doc['image'] );
			$image_path = WP_CONTENT_DIR . '/uploads/' . $doc['image'];
			if ( file_exists( $image_path ) ) {
				$filetype   = wp_check_filetype( basename( $image_path ) );
				$attachment = array(
					'post_mime_type' => $filetype['type'],
					'post_title'     => sanitize_file_name( basename( $image_path ) ),
					'post_status'    => 'inherit',
				);
				$attach_id = wp_insert_attachment( $attachment, $image_path, $post_id );
				if ( $attach_id && ! is_wp_error( $attach_id ) ) {
					set_post_thumbnail( $post_id, $attach_id );
				}
			}
		}
	}

	update_option( 'dentcure_doctors_seeded', 1 );
}
add_action( 'init', 'dentcure_seed_doctors', 21 );
