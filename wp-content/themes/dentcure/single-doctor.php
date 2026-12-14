<?php
dentcure_enqueue_page_css( 'post-189e88d.css' );
get_header();

$designation = get_post_meta( get_the_ID(), '_doctor_designation', true );
?>

<div class="dentcure-breadcrumb-wrapper has-bg no-color banner-dark">
	<span class="banner-image" style="background-image:url(<?php echo esc_url( content_url( 'uploads/2025/08/breadcumb-scaled.webp' ) ); ?>);background-position: center center;background-attachment: scroll;background-repeat: no-repeat;background-size: cover;"></span>
	<div class="container d-flex flex-column align-items-center">
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<div class="breadcrumb-area">
			<div class="entry-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span><?php the_title(); ?></span>
			</div>
		</div>
	</div>
</div>

<div class="container" style="padding:80px 0;">
	<div class="row team-single-wrap">
		<div class="col-lg-8 col-12 rt-team-content-details">
			<div class="team-heading">
				<h2 class="rt-about-title">About Me</h2>
				<span class="designation"><?php echo esc_html( $designation ); ?></span>
				<div class="rt-divider"></div>
			</div>
			<?php the_content(); ?>
		</div>
		<div class="col-lg-4 col-12 order-2">
			<div class="team-single-image team-thumb-square sidebar-sticky">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'full', array( 'class' => 'attachment-full size-full wp-post-image' ) ); ?>
				<?php endif; ?>
				<div class="rt-team-personal-info">
					<div class="team-info">
						<ul>
							<li><i class="icon-rt-phone-2"></i> <a href="tel:+123-7767-8989">+123-7767-8989</a></li>
							<li><i class="icon-rt-email"></i> info@gmail.com</li>
							<li><i class="icon-rt-clock"></i> Saturday - Friday</li>
						</ul>
					</div>
					<div class="rt-appointment-btn">
						<a href="<?php echo esc_url( home_url( '/appointment/' ) ); ?>">Book Appointment</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
