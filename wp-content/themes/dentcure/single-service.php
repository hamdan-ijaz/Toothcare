<?php
dentcure_enqueue_page_css( 'post-189e88d.css' );
get_header();

$terms = get_the_terms( get_the_ID(), 'service_category' );
$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
$services_page = get_page_by_path( 'services' );
$services_url  = $services_page ? get_permalink( $services_page ) : home_url( '/services/' );

$hero_image    = get_field( 'hero_image' );
$intro_title   = get_field( 'intro_title' );
$intro_text    = get_field( 'intro_text' );
$benefits_title = get_field( 'benefits_title' );
$benefits_text  = get_field( 'benefits_text' );
$feature_image  = get_field( 'feature_image' );
$checklist      = get_field( 'checklist' );
$closing_title  = get_field( 'closing_title' );
$closing_text   = get_field( 'closing_text' );
$faqs           = get_field( 'faqs' );

$sibling_services = $cat ? get_posts( array(
	'post_type'      => 'service',
	'posts_per_page' => -1,
	'orderby'        => 'title',
	'order'          => 'ASC',
	'tax_query'      => array( array(
		'taxonomy' => 'service_category',
		'field'    => 'term_id',
		'terms'    => $cat->term_id,
	) ),
) ) : array();
?>

<div class="dentcure-breadcrumb-wrapper has-bg no-color banner-dark">
	<span class="banner-image" style="background-image:url(<?php echo esc_url( content_url( 'uploads/2025/08/breadcumb-scaled.webp' ) ); ?>);background-position: center center;background-attachment: scroll;background-repeat: no-repeat;background-size: cover;"></span>
	<div class="container d-flex flex-column align-items-center">
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<div class="breadcrumb-area">
			<div class="entry-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
				<a href="<?php echo esc_url( $services_url ); ?>">Services</a>
				<?php if ( $cat ) : ?> / <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?>
				/ <span><?php the_title(); ?></span>
			</div>
		</div>
	</div>
</div>

<div class="container" style="padding: 60px 0;">
	<div class="row">

		<!-- Sidebar -->
		<div class="col-lg-4 col-12 order-lg-1 order-2">
			<div class="rt-widget-box" style="border:1px solid var(--rt-border-color);border-radius:16px;padding:24px;margin-bottom:24px;">
				<h3 style="margin-top:0;">Dental Services</h3>
				<div class="rt-divider" style="width:50px;height:3px;background:var(--rt-secondary-color);margin-bottom:20px;"></div>
				<ul style="list-style:none;padding:0;margin:0;">
					<?php foreach ( $sibling_services as $sib ) :
						$is_current = $sib->ID === get_the_ID();
					?>
					<li style="margin-bottom:10px;">
						<a href="<?php echo esc_url( get_permalink( $sib ) ); ?>" style="display:flex;justify-content:space-between;align-items:center;padding:12px 18px;border-radius:30px;<?php echo $is_current ? 'background:var(--rt-secondary-color);color:#fff;' : 'background:var(--rt-gray20,#E6F3FA);color:var(--rt-title-color);'; ?>text-decoration:none;">
							<span><?php echo esc_html( get_the_title( $sib ) ); ?></span>
							<i class="icon-rt-right-arrow"></i>
						</a>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="rt-widget-box" style="background:var(--rt-title-color);border-radius:16px;padding:28px;color:#fff;">
				<h3 style="color:#fff;margin-top:0;">We Always Take Care Of Your Smile &amp; Self Confident</h3>
				<div style="display:flex;align-items:center;gap:12px;margin:18px 0;">
					<span style="background:var(--rt-secondary-color);border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="icon-rt-phone-2"></i></span>
					<div>
						<div style="opacity:.8;font-size:14px;">Hot Line Number:</div>
						<div style="font-weight:700;font-size:18px;"><?php echo esc_html( get_field( 'hotline_number', 'option' ) ); ?></div>
					</div>
				</div>
				<div style="display:flex;align-items:center;gap:12px;">
					<span style="background:var(--rt-secondary-color);border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="icon-rt-clock"></i></span>
					<div>
						<div style="font-weight:700;"><?php echo esc_html( get_field( 'office_hours', 'option' ) ); ?></div>
					</div>
				</div>
			</div>
		</div>

		<!-- Main content -->
		<div class="col-lg-8 col-12 order-lg-2 order-1">

			<?php if ( $hero_image ) : ?>
				<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;border-radius:16px;margin-bottom:32px;" />
			<?php endif; ?>

			<?php if ( $intro_title || $intro_text ) : ?>
				<h2><?php echo esc_html( $intro_title ); ?></h2>
				<div class="rt-content"><?php echo wp_kses_post( wpautop( $intro_text ) ); ?></div>
			<?php endif; ?>

			<?php if ( $benefits_title || $benefits_text ) : ?>
				<h2 style="margin-top:36px;"><?php echo esc_html( $benefits_title ); ?></h2>
				<div class="rt-content"><?php echo wp_kses_post( wpautop( $benefits_text ) ); ?></div>
			<?php endif; ?>

			<?php if ( $feature_image || $checklist ) : ?>
			<div class="row" style="margin:36px 0;align-items:center;">
				<?php if ( $feature_image ) : ?>
				<div class="col-md-6" style="position:relative;">
					<img src="<?php echo esc_url( $feature_image ); ?>" alt="" style="width:100%;border-radius:16px;" />
					<span style="position:absolute;top:16px;left:16px;background:#fff;border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;"><i class="icon-rt-video" style="color:var(--rt-secondary-color);"></i></span>
				</div>
				<?php endif; ?>
				<?php if ( $checklist ) : ?>
				<div class="col-md-6">
					<ul style="list-style:none;padding:0;margin:0;">
						<?php foreach ( $checklist as $row ) : ?>
						<li style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
							<i class="icon-rt-round-tick" style="color:var(--rt-secondary-color);"></i>
							<span><?php echo esc_html( $row['item'] ); ?></span>
						</li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<?php if ( $closing_title || $closing_text ) : ?>
				<h2><?php echo esc_html( $closing_title ); ?></h2>
				<div class="rt-content"><?php echo wp_kses_post( wpautop( $closing_text ) ); ?></div>
			<?php endif; ?>

			<?php if ( $faqs ) : ?>
			<div class="rt-service-faq" style="margin-top:36px;background:var(--rt-gray20,#E6F3FA);border-radius:16px;padding:8px 24px;">
				<?php foreach ( $faqs as $i => $row ) : ?>
				<details <?php echo $i === 0 ? 'open' : ''; ?> style="padding:18px 0;border-bottom:<?php echo $i < count( $faqs ) - 1 ? '1px solid rgba(0,0,0,.08)' : 'none'; ?>;">
					<summary style="cursor:pointer;font-weight:700;color:var(--rt-title-color);list-style:none;display:flex;justify-content:space-between;align-items:center;">
						<span><?php echo esc_html( $row['question'] ); ?></span>
					</summary>
					<p style="margin:12px 0 0;color:var(--rt-body-color);"><?php echo esc_html( $row['answer'] ); ?></p>
				</details>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

		</div>
	</div>
</div>

<?php get_footer(); ?>
