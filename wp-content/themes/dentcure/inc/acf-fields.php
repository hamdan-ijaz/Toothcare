<?php
/**
 * ACF field group registration (code-based, no manual UI setup needed).
 */

if ( ! function_exists( 'acf_add_options_page' ) ) {
	return;
}

acf_add_options_page( array(
	'page_title' => 'Theme Options',
	'menu_title' => 'Theme Options',
	'menu_slug'  => 'dentcure-options',
	'capability' => 'edit_posts',
	'redirect'   => false,
	'icon_url'   => 'dashicons-admin-customizer',
) );

add_action( 'acf/init', function () {

	// ---------------------------------------------------------------
	// Theme Options (global / repeated-everywhere content)
	// ---------------------------------------------------------------
	acf_add_local_field_group( array(
		'key'    => 'group_theme_options',
		'title'  => 'Theme Options',
		'fields' => array(

			array( 'key' => 'field_tab_contact', 'label' => 'Contact / Sidebar Box', 'type' => 'tab' ),
			array( 'key' => 'field_hotline_number', 'label' => 'Hotline Number', 'name' => 'hotline_number', 'type' => 'text', 'default_value' => '+123-7767-8989' ),
			array( 'key' => 'field_office_hours', 'label' => 'Office Hours', 'name' => 'office_hours', 'type' => 'text', 'default_value' => 'Saturday - Friday, 09:00am - 08:00pm' ),
			array( 'key' => 'field_office_email', 'label' => 'Office Email', 'name' => 'office_email', 'type' => 'email', 'default_value' => 'info@gmail.com' ),
			array( 'key' => 'field_office_address', 'label' => 'Office Address', 'name' => 'office_address', 'type' => 'text', 'default_value' => '57 Park Ave, New York' ),

			array( 'key' => 'field_tab_hero', 'label' => 'Homepage Hero', 'type' => 'tab' ),
			array( 'key' => 'field_hero_subtitle', 'label' => 'Hero Subtitle', 'name' => 'hero_subtitle', 'type' => 'text', 'default_value' => 'We Care For Your Smile' ),
			array( 'key' => 'field_hero_title', 'label' => 'Hero Title', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Transforming Your Smile With Excellence' ),
			array( 'key' => 'field_hero_description', 'label' => 'Hero Description', 'name' => 'hero_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => "Focused on preventive care and overall dental wellness for the whole family. We combine modern equipment with a gentle approach." ),
			array( 'key' => 'field_hero_image', 'label' => 'Hero Image', 'name' => 'hero_image', 'type' => 'image', 'return_format' => 'url' ),
			array( 'key' => 'field_hero_feature_1', 'label' => 'Hero Feature 1', 'name' => 'hero_feature_1', 'type' => 'text', 'default_value' => 'Advanced Root Canal Treatment' ),
			array( 'key' => 'field_hero_feature_2', 'label' => 'Hero Feature 2', 'name' => 'hero_feature_2', 'type' => 'text', 'default_value' => 'Modern Cosmetic Dentistry' ),
			array( 'key' => 'field_hero_button_text', 'label' => 'Hero Button Text', 'name' => 'hero_button_text', 'type' => 'text', 'default_value' => 'Take Our Service' ),

			array( 'key' => 'field_tab_marquee', 'label' => 'Offers Ticker', 'type' => 'tab' ),
			array(
				'key' => 'field_marquee_offers', 'label' => 'Offers', 'name' => 'marquee_offers', 'type' => 'repeater',
				'layout' => 'table', 'button_label' => 'Add Offer',
				'sub_fields' => array(
					array( 'key' => 'field_offer_text', 'label' => 'Offer Text', 'name' => 'offer_text', 'type' => 'text' ),
				),
			),

			array( 'key' => 'field_tab_why', 'label' => 'Why Choose Us', 'type' => 'tab' ),
			array( 'key' => 'field_why_subtitle', 'label' => 'Subtitle', 'name' => 'why_subtitle', 'type' => 'text', 'default_value' => 'Why Choose Us' ),
			array( 'key' => 'field_why_title', 'label' => 'Title', 'name' => 'why_title', 'type' => 'text', 'default_value' => 'Your Smile Matters Expert Dental Care A Bright Tomorrow' ),
			array( 'key' => 'field_why_description', 'label' => 'Description', 'name' => 'why_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Our clinic was created to make your smile beautiful, healthy and white with a wide range of dental treatments.' ),
			array(
				'key' => 'field_why_points', 'label' => 'Points', 'name' => 'why_points', 'type' => 'repeater',
				'layout' => 'table', 'button_label' => 'Add Point',
				'sub_fields' => array(
					array( 'key' => 'field_why_point_text', 'label' => 'Point', 'name' => 'point_text', 'type' => 'text' ),
				),
			),

			array( 'key' => 'field_tab_transform', 'label' => 'Before / After', 'type' => 'tab' ),
			array( 'key' => 'field_transform_subtitle', 'label' => 'Subtitle', 'name' => 'transform_subtitle', 'type' => 'text', 'default_value' => 'See The Transformation' ),
			array( 'key' => 'field_transform_title', 'label' => 'Title', 'name' => 'transform_title', 'type' => 'text', 'default_value' => 'Stunning Results Showcase The Life Changing Impact' ),
			array( 'key' => 'field_transform_description', 'label' => 'Description', 'name' => 'transform_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Our clinic was created to make your smile beautiful, healthy and white through comprehensive dental restoration.' ),
			array( 'key' => 'field_before_image', 'label' => 'Before Image', 'name' => 'before_image', 'type' => 'image', 'return_format' => 'url' ),
			array( 'key' => 'field_after_image', 'label' => 'After Image', 'name' => 'after_image', 'type' => 'image', 'return_format' => 'url' ),

			array( 'key' => 'field_tab_stats', 'label' => 'Stats / Counters', 'type' => 'tab' ),
			array(
				'key' => 'field_stats', 'label' => 'Stats', 'name' => 'stats', 'type' => 'repeater',
				'layout' => 'table', 'button_label' => 'Add Stat',
				'sub_fields' => array(
					array( 'key' => 'field_stat_number', 'label' => 'Number', 'name' => 'number', 'type' => 'text' ),
					array( 'key' => 'field_stat_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
				),
			),

			array( 'key' => 'field_tab_testimonials', 'label' => 'Testimonials', 'type' => 'tab' ),
			array(
				'key' => 'field_testimonials', 'label' => 'Testimonials', 'name' => 'testimonials', 'type' => 'repeater',
				'layout' => 'block', 'button_label' => 'Add Testimonial',
				'sub_fields' => array(
					array( 'key' => 'field_testi_name', 'label' => 'Name', 'name' => 'name', 'type' => 'text' ),
					array( 'key' => 'field_testi_role', 'label' => 'Role', 'name' => 'role', 'type' => 'text' ),
					array( 'key' => 'field_testi_photo', 'label' => 'Photo', 'name' => 'photo', 'type' => 'image', 'return_format' => 'url' ),
					array( 'key' => 'field_testi_quote', 'label' => 'Quote', 'name' => 'quote', 'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'field_testi_rating', 'label' => 'Rating (1-5)', 'name' => 'rating', 'type' => 'number', 'default_value' => 5 ),
				),
			),

			array( 'key' => 'field_tab_dentist', 'label' => 'Dentist Intro Section', 'type' => 'tab' ),
			array( 'key' => 'field_dentist_subtitle', 'label' => 'Subtitle', 'name' => 'dentist_subtitle', 'type' => 'text', 'default_value' => 'Shortly Know About Us' ),
			array( 'key' => 'field_dentist_title', 'label' => 'Title', 'name' => 'dentist_title', 'type' => 'text', 'default_value' => 'Are You Looking For A Dentist To Give You A Special Smile?' ),
			array( 'key' => 'field_dentist_description', 'label' => 'Description', 'name' => 'dentist_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Our clinic was created to make your smile beautiful, healthy and white. We offer a wide range of dental treatment and restoration services with a focus on patient comfort and satisfaction.' ),
			array( 'key' => 'field_dentist_image', 'label' => 'Image', 'name' => 'dentist_image', 'type' => 'image', 'return_format' => 'url' ),
			array( 'key' => 'field_dentist_points', 'label' => 'Points', 'name' => 'dentist_points', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Add Point',
				'sub_fields' => array( array( 'key' => 'field_dentist_point_text', 'label' => 'Point', 'name' => 'point_text', 'type' => 'text' ) ),
			),
			array( 'key' => 'field_dentist_quality_title', 'label' => 'Quality Title', 'name' => 'dentist_quality_title', 'type' => 'text', 'default_value' => 'The Right Choice For Quality Dental Service' ),
			array( 'key' => 'field_dentist_quality_points', 'label' => 'Quality Points', 'name' => 'dentist_quality_points', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Add Point',
				'sub_fields' => array( array( 'key' => 'field_dentist_quality_point_text', 'label' => 'Point', 'name' => 'point_text', 'type' => 'text' ) ),
			),

			array( 'key' => 'field_tab_care', 'label' => 'Care Section', 'type' => 'tab' ),
			array( 'key' => 'field_care_subtitle', 'label' => 'Subtitle', 'name' => 'care_subtitle', 'type' => 'text', 'default_value' => 'Providing Dental Services' ),
			array( 'key' => 'field_care_title', 'label' => 'Title', 'name' => 'care_title', 'type' => 'text', 'default_value' => 'Advanced Dental Care Personalized For Your Valuable Smile' ),
			array( 'key' => 'field_care_description', 'label' => 'Description', 'name' => 'care_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Our clinic was created to make your smile beautiful, healthy and white. We offer a wide range of dental treatment and restoration.' ),

			array( 'key' => 'field_tab_doctors_section', 'label' => 'Doctors Section', 'type' => 'tab' ),
			array( 'key' => 'field_doctors_subtitle', 'label' => 'Subtitle', 'name' => 'doctors_subtitle', 'type' => 'text', 'default_value' => 'Our Dental Team' ),
			array( 'key' => 'field_doctors_title', 'label' => 'Title', 'name' => 'doctors_title', 'type' => 'text', 'default_value' => 'Specialized Dental Care Doctors' ),
			array( 'key' => 'field_doctors_description', 'label' => 'Description', 'name' => 'doctors_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Our clinic was created to make your smile beautiful, healthy and white with a wide range of dental treatment and restoration.' ),

			array( 'key' => 'field_tab_pricing', 'label' => 'Pricing Section', 'type' => 'tab' ),
			array( 'key' => 'field_pricing_subtitle', 'label' => 'Subtitle', 'name' => 'pricing_subtitle', 'type' => 'text', 'default_value' => 'Pricing Plan' ),
			array( 'key' => 'field_pricing_title', 'label' => 'Title', 'name' => 'pricing_title', 'type' => 'text', 'default_value' => 'Essential Affordable Pricing Plans' ),
			array( 'key' => 'field_pricing_description', 'label' => 'Description', 'name' => 'pricing_description', 'type' => 'text', 'default_value' => 'We treat every patient as an individual and create treatment plans.' ),
			array( 'key' => 'field_pricing_plans', 'label' => 'Plans', 'name' => 'pricing_plans', 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Add Plan',
				'sub_fields' => array(
					array( 'key' => 'field_plan_name', 'label' => 'Plan Name', 'name' => 'plan_name', 'type' => 'text' ),
					array( 'key' => 'field_plan_subtitle', 'label' => 'Plan Subtitle', 'name' => 'plan_subtitle', 'type' => 'text' ),
					array( 'key' => 'field_plan_price', 'label' => 'Price', 'name' => 'price', 'type' => 'text' ),
					array( 'key' => 'field_plan_period', 'label' => 'Period', 'name' => 'period', 'type' => 'text', 'default_value' => 'mo' ),
					array( 'key' => 'field_plan_featured', 'label' => 'Featured Plan?', 'name' => 'featured', 'type' => 'true_false' ),
					array( 'key' => 'field_plan_features', 'label' => 'Features', 'name' => 'features', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Add Feature',
						'sub_fields' => array( array( 'key' => 'field_plan_feature_text', 'label' => 'Feature', 'name' => 'feature_text', 'type' => 'text' ) ),
					),
				),
			),

			array( 'key' => 'field_tab_home_faq', 'label' => 'Homepage FAQ Section', 'type' => 'tab' ),
			array( 'key' => 'field_home_faq_subtitle', 'label' => 'Subtitle', 'name' => 'home_faq_subtitle', 'type' => 'text', 'default_value' => "FAQ's" ),
			array( 'key' => 'field_home_faq_title', 'label' => 'Title', 'name' => 'home_faq_title', 'type' => 'text', 'default_value' => 'Everything You Need To Know About Dental Care' ),
			array( 'key' => 'field_home_faqs', 'label' => 'FAQs', 'name' => 'home_faqs', 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Add FAQ',
				'sub_fields' => array(
					array( 'key' => 'field_home_faq_q', 'label' => 'Question', 'name' => 'question', 'type' => 'text' ),
					array( 'key' => 'field_home_faq_a', 'label' => 'Answer', 'name' => 'answer', 'type' => 'textarea', 'rows' => 2 ),
				),
			),

			array( 'key' => 'field_tab_blog_section', 'label' => 'Blog Section', 'type' => 'tab' ),
			array( 'key' => 'field_blog_subtitle', 'label' => 'Subtitle', 'name' => 'blog_subtitle', 'type' => 'text', 'default_value' => 'Our Latest News' ),
			array( 'key' => 'field_blog_title', 'label' => 'Title', 'name' => 'blog_title', 'type' => 'text', 'default_value' => 'Our Insights & Articles' ),
			array( 'key' => 'field_blog_description', 'label' => 'Description', 'name' => 'blog_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Our clinic was created to make your smile beautiful, healthy and white with a wide range of dental treatment and restoration.' ),

			array( 'key' => 'field_tab_cta', 'label' => 'Appointment CTA', 'type' => 'tab' ),
			array( 'key' => 'field_cta_title', 'label' => 'CTA Title', 'name' => 'cta_title', 'type' => 'text', 'default_value' => 'Book an appointment' ),
			array( 'key' => 'field_cta_description', 'label' => 'CTA Description', 'name' => 'cta_description', 'type' => 'text', 'default_value' => "Get your dental health back on track with us" ),

			array( 'key' => 'field_tab_footer', 'label' => 'Footer', 'type' => 'tab' ),
			array( 'key' => 'field_footer_about', 'label' => 'About Text', 'name' => 'footer_about', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Manage and streamline operations across multiple locations to improve efficiency and patient care.' ),
			array( 'key' => 'field_footer_address', 'label' => 'Footer Address', 'name' => 'footer_address', 'type' => 'text', 'default_value' => '1487 Rocky Horse Carrefour, Arlington, TX 16819 United States' ),
			array( 'key' => 'field_footer_phone', 'label' => 'Footer Phone', 'name' => 'footer_phone', 'type' => 'text', 'default_value' => '1800 6565 222' ),
			array( 'key' => 'field_footer_email', 'label' => 'Footer Email', 'name' => 'footer_email', 'type' => 'email', 'default_value' => 'info@gmail.com' ),
			array( 'key' => 'field_social_facebook', 'label' => 'Facebook URL', 'name' => 'social_facebook', 'type' => 'url' ),
			array( 'key' => 'field_social_twitter', 'label' => 'Twitter/X URL', 'name' => 'social_twitter', 'type' => 'url' ),
			array( 'key' => 'field_social_instagram', 'label' => 'Instagram URL', 'name' => 'social_instagram', 'type' => 'url' ),
			array( 'key' => 'field_social_pinterest', 'label' => 'Pinterest URL', 'name' => 'social_pinterest', 'type' => 'url' ),

		),
		'location' => array(
			array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'dentcure-options' ) ),
		),
	) );

	// ---------------------------------------------------------------
	// Service Category fields (taxonomy: service_category)
	// ---------------------------------------------------------------
	acf_add_local_field_group( array(
		'key'    => 'group_service_category',
		'title'  => 'Category Details',
		'fields' => array(
			array( 'key' => 'field_cat_icon', 'label' => 'Icon (SVG/HTML or icon class)', 'name' => 'category_icon_class', 'type' => 'text', 'instructions' => 'e.g. icon-rt-tooth (fontello icon class)' ),
			array( 'key' => 'field_cat_description', 'label' => 'Short Description', 'name' => 'category_description', 'type' => 'textarea', 'rows' => 2 ),
		),
		'location' => array(
			array( array( 'param' => 'taxonomy', 'operator' => '==', 'value' => 'service_category' ) ),
		),
	) );

	// ---------------------------------------------------------------
	// Service fields (post type: service)
	// ---------------------------------------------------------------
	acf_add_local_field_group( array(
		'key'    => 'group_service_details',
		'title'  => 'Service Details',
		'fields' => array(
			array( 'key' => 'field_svc_short_desc', 'label' => 'Short Description (card excerpt)', 'name' => 'short_description', 'type' => 'textarea', 'rows' => 2 ),

			array( 'key' => 'field_svc_hero_image', 'label' => 'Hero Image', 'name' => 'hero_image', 'type' => 'image', 'return_format' => 'url' ),

			array( 'key' => 'field_svc_intro_title', 'label' => 'Intro Title', 'name' => 'intro_title', 'type' => 'text', 'default_value' => 'Dental Care For Everyone' ),
			array( 'key' => 'field_svc_intro_text', 'label' => 'Intro Text', 'name' => 'intro_text', 'type' => 'textarea', 'rows' => 4 ),

			array( 'key' => 'field_svc_benefits_title', 'label' => 'Benefits Title', 'name' => 'benefits_title', 'type' => 'text', 'default_value' => 'Key Benefits' ),
			array( 'key' => 'field_svc_benefits_text', 'label' => 'Benefits Text', 'name' => 'benefits_text', 'type' => 'textarea', 'rows' => 4 ),

			array( 'key' => 'field_svc_feature_image', 'label' => 'Feature Image', 'name' => 'feature_image', 'type' => 'image', 'return_format' => 'url' ),
			array(
				'key' => 'field_svc_checklist', 'label' => 'Checklist', 'name' => 'checklist', 'type' => 'repeater',
				'layout' => 'table', 'button_label' => 'Add Item',
				'sub_fields' => array(
					array( 'key' => 'field_svc_checklist_item', 'label' => 'Item', 'name' => 'item', 'type' => 'text' ),
				),
			),

			array( 'key' => 'field_svc_closing_title', 'label' => 'Closing Title', 'name' => 'closing_title', 'type' => 'text', 'default_value' => 'Everything You Need To Know' ),
			array( 'key' => 'field_svc_closing_text', 'label' => 'Closing Text', 'name' => 'closing_text', 'type' => 'textarea', 'rows' => 4 ),

			array(
				'key' => 'field_svc_faqs', 'label' => 'FAQs', 'name' => 'faqs', 'type' => 'repeater',
				'layout' => 'block', 'button_label' => 'Add FAQ',
				'sub_fields' => array(
					array( 'key' => 'field_svc_faq_q', 'label' => 'Question', 'name' => 'question', 'type' => 'text' ),
					array( 'key' => 'field_svc_faq_a', 'label' => 'Answer', 'name' => 'answer', 'type' => 'textarea', 'rows' => 2 ),
				),
			),
		),
		'location' => array(
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'service' ) ),
		),
	) );

} );
