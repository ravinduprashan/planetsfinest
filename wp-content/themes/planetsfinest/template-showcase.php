<?php
/**
 * Template Name: Immersive Product Showcase
 * Template Post Type: page
 *
 * Cinematic, scroll-driven 3D product storytelling template.
 * Standalone document (own header/footer) so it never inherits the classic
 * template's layout; still runs wp_head()/wp_footer() for WP integration.
 *
 * Structure:
 *   nav (HUD) → hero → manifesto → theater (one scene per product) → collection → closing → footer
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page_id  = get_queried_object_id();
$products = pf_showcase_get_products( $page_id );
$copy     = pf_showcase_site_copy( $page_id );
$total    = count( $products );
$args     = compact( 'products', 'copy', 'total', 'page_id' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#07110b">
	<script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'xp-body' ); ?>>
<?php wp_body_open(); ?>

<a class="xp-skip" href="#xp-collection">Skip to the collection</a>

<?php pf_showcase_part( 'nav', $args ); ?>

<!-- Global canvas FX layer (particles / splashes / embers). Purely decorative. -->
<canvas class="xp-fx" id="xp-fx" aria-hidden="true"></canvas>
<div class="xp-curtain" aria-hidden="true"></div>

<main id="xp-main" class="xp-main">
	<?php pf_showcase_part( 'hero', $args ); ?>
	<?php pf_showcase_part( 'manifesto', $args ); ?>

	<section class="xp-theater" id="xp-theater" aria-label="Product stories">
		<?php
		foreach ( $products as $index => $product ) {
			pf_showcase_part(
				'scene',
				array(
					'product' => $product,
					'index'   => $index,
					'total'   => $total,
					'copy'    => $copy,
				)
			);
		}
		?>
	</section>

	<?php pf_showcase_part( 'finale', $args ); ?>
</main>

<?php pf_showcase_part( 'footer', $args ); ?>

<?php wp_footer(); ?>
</body>
</html>
