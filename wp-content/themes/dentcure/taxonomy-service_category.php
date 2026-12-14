<?php
dentcure_enqueue_page_css( 'post-189e88d.css' );
get_header();

$dentcure_term = get_queried_object();
$services_page = get_page_by_path( 'services' );
$services_url  = $services_page ? get_permalink( $services_page ) : home_url( '/services/' );

$dentcure_services_in_cat = get_posts( array(
	'post_type'      => 'service',
	'posts_per_page' => -1,
	'tax_query'      => array( array(
		'taxonomy' => 'service_category',
		'field'    => 'term_id',
		'terms'    => $dentcure_term->term_id,
	) ),
) );

$TOOTH_SVG = '<svg xmlns="http://www.w3.org/2000/svg" width="36" height="34" viewBox="0 0 36 34" fill="none"><path d="M10.841 33.6482C8.54339 33.6482 6.77884 31.948 5.99767 28.9795C5.79548 28.0881 5.69439 27.169 5.69439 26.2592C5.69439 25.5239 5.62086 24.7795 5.48301 24.0535C5.1062 22.3717 4.17798 20.9472 3.19462 19.4308C2.33992 18.2176 1.62307 16.9034 1.05327 15.5341C0.226139 13.4111 0.134236 11.0492 0.795939 8.87107C0.53861 8.37479 0.382375 7.84175 0.345613 7.28114C0.299662 6.69296 0.382375 6.11397 0.584562 5.57174C1.23708 4.00938 3.04757 3.07197 5.82305 2.86978C7.02698 2.24484 8.45149 1.9048 9.85761 1.9048C11.8243 1.9048 14.7836 2.5665 17.7797 5.70041C20.1508 3.21902 22.8895 1.9048 25.6834 1.9048C26.5472 1.9048 27.4203 2.03346 28.2658 2.29079C28.3486 2.18051 28.4313 2.05184 28.5048 1.93237L28.8908 1.2339C29.0378 0.958194 29.2584 0.728436 29.5341 0.572201C29.8006 0.415965 30.1039 0.333252 30.4164 0.333252C30.7288 0.333252 31.0321 0.415965 31.3078 0.572201C31.5744 0.728436 31.7949 0.958194 31.9512 1.2339L32.3372 1.93237C32.6312 2.46541 33.0632 2.90654 33.5962 3.19145L34.2947 3.57744C34.5704 3.72448 34.8002 3.94505 34.9564 4.22076C35.1126 4.49647 35.1953 4.79975 35.1953 5.11222C35.1953 5.4247 35.1126 5.72798 34.9564 5.9945C34.8002 6.26102 34.5704 6.48158 34.2947 6.63782L33.8995 6.8492C34.6164 8.12665 35.0575 9.56953 35.1678 11.04C35.2873 12.5656 35.0575 14.1279 34.4969 15.5524C34.4601 15.6352 34.4234 15.7271 34.3866 15.8098L34.3406 15.9201C35.2689 17.4732 35.4986 18.9069 35.0024 20.0833C34.4142 21.4894 32.861 22.39 30.5083 22.6933C30.3153 23.1437 30.1682 23.6032 30.058 24.0811C29.9201 24.7979 29.8466 25.5423 29.8466 26.2776C29.8466 27.1874 29.7455 28.0972 29.5433 28.9887C28.7621 31.9664 26.9792 33.6666 24.6448 33.6666C20.8676 33.5747 19.9578 30.0272 19.2317 27.169L19.149 26.8382C18.7998 25.4596 18.4046 23.8881 17.7705 23.8881C17.1363 23.8881 16.7412 25.4504 16.3919 26.829L16.3092 27.169C15.5832 30.0272 14.6733 33.5839 10.9513 33.6666H10.841V33.6482Z" fill="white"></path></svg>';
?>

<div class="dentcure-breadcrumb-wrapper has-bg no-color banner-dark">
	<span class="banner-image" style="background-image:url(<?php echo esc_url( content_url( 'uploads/2025/08/breadcumb-scaled.webp' ) ); ?>);background-position: center center;background-attachment: scroll;background-repeat: no-repeat;background-size: cover;"></span>
	<div class="container d-flex flex-column align-items-center">
		<h1 class="entry-title"><?php echo esc_html( $dentcure_term->name ); ?></h1>
		<div class="breadcrumb-area">
			<div class="entry-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
				<a href="<?php echo esc_url( $services_url ); ?>">Services</a> /
				<span><?php echo esc_html( $dentcure_term->name ); ?></span>
			</div>
		</div>
	</div>
</div>

<div class="container" style="padding: 60px 0;">
	<?php if ( ! empty( $dentcure_term->description ) ) : ?>
		<p style="max-width:760px;margin:0 0 40px;font-size:18px;"><?php echo esc_html( $dentcure_term->description ); ?></p>
	<?php endif; ?>

	<div class="row g-4">
		<?php foreach ( $dentcure_services_in_cat as $dentcure_service ) :
			$link = get_permalink( $dentcure_service );
			$short = get_field( 'short_description', $dentcure_service->ID );
		?>
		<div class="col-lg-3 col-md-6 col-sm-6 col-12">
			<div class="rt-info-box rt-info-layout-3">
				<div class="info-box wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1200ms">
					<div class="info-icon-holder icon-holder">
						<div class="info-icon">
							<a href="<?php echo esc_url( $link ); ?>" aria-label="service link"><?php echo $TOOTH_SVG; ?></a>
						</div>
					</div>
					<div class="info-content-holder">
						<h3 class="info-title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $dentcure_service ) ); ?></a></h3>
						<div class="content-holder"><p><?php echo esc_html( wp_trim_words( $short, 10 ) ); ?></p></div>
						<div class="button-hover-visibility">
							<a class="rt-button rt-button-1" href="<?php echo esc_url( $link ); ?>" aria-label="service link">
								<span class="btn button-1">Read More</span>
								<span class="icon-area"><i aria-hidden="true" class="icon-rt-right-arrow"></i></span>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<?php if ( empty( $dentcure_services_in_cat ) ) : ?>
		<p>No services found in this category yet.</p>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
