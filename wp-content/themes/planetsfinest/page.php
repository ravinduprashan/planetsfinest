<?php
/**
 * Standard Page Template (About Us, Our Products, Recipes, Journals, Contact Us)
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_front_page() ) {
	require get_template_directory() . '/template-home.php';
	return;
}

if ( is_page( 'our-products' ) ) {
	require get_template_directory() . '/archive-product.php';
	return;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="pf-page-banner">
		<div class="pf-container">
			<h1><?php the_title(); ?></h1>
			<p>Planet's Finest — Naturally, Better</p>
		</div>
	</div>

	<div class="pf-page-content">
		<div class="pf-container">
			<?php the_content(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
