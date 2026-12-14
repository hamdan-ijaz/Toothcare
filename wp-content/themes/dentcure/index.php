<?php
get_header();
?>
<div class="container" style="padding:60px 0;">
<?php
if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		the_title( '<h2>', '</h2>' );
		the_content();
	endwhile;
else :
	echo '<p>' . esc_html__( 'Nothing found.', 'dentcure' ) . '</p>';
endif;
?>
</div>
<?php
get_footer();
