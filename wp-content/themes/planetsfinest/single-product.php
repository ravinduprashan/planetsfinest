<?php
/**
 * Single WooCommerce Product Template (Planet's Finest Export Specification Layout)
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$prod_id     = get_the_ID();
	$thumb_url   = get_the_post_thumbnail_url( $prod_id, 'full' );
	if ( ! $thumb_url ) {
		$asset     = get_post_meta( $prod_id, '_pf_asset_image', true );
		$thumb_url = $asset ? pf_asset_img( $asset ) : pf_asset_img( 'virgin-coconut-oil.jpg' );
	}
	$net_weight  = pf_field( 'pf_net_weight', $prod_id, '400g / 400ml' );
	$ingredients = pf_field( 'pf_ingredients', $prod_id, '100% Certified Organic Ingredients' );
	$packaging   = pf_field( 'pf_packaging', $prod_id, 'Export Retail & Bulk Foodservice Packaging' );
	$shelf_life  = pf_field( 'pf_shelf_life', $prod_id, '24 Months (Ambient Storage)' );
	$badge       = pf_field( 'pf_badge', $prod_id, '100% Certified Organic' );
	?>

	<div class="pf-page-banner">
		<div class="pf-container">
			<h1><?php the_title(); ?></h1>
			<p>Planet's Finest — Certified Organic Ceylon Export Range</p>
		</div>
	</div>

	<section class="pf-spotlight-section" style="padding-top: 60px;">
		<div class="pf-container">
			<div class="pf-spotlight-grid" style="margin-top: 0;">
				<div class="pf-spotlight-image-wrap">
					<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>">
				</div>
				<div class="pf-spotlight-info">
					<div class="pf-hero-welcome-badge" style="background: rgba(134,188,37,0.14); color: #5F6E1E; border-color: #86BC25;">
						<span class="pf-hero-welcome-dot"></span>
						<span><?php echo esc_html( $badge ); ?></span>
					</div>
					<h3><?php the_title(); ?></h3>
					<div style="font-size: 15.5px; line-height: 1.8; color: #666; margin-bottom: 24px;">
						<?php the_content(); ?>
					</div>

					<div class="pf-spec-grid">
						<div class="pf-spec-item">
							<div class="pf-spec-label">INGREDIENTS</div>
							<div class="pf-spec-value"><?php echo esc_html( $ingredients ); ?></div>
						</div>
						<div class="pf-spec-item">
							<div class="pf-spec-label">PACKAGING</div>
							<div class="pf-spec-value"><?php echo esc_html( $packaging ); ?></div>
						</div>
						<div class="pf-spec-item">
							<div class="pf-spec-label">SHELF LIFE</div>
							<div class="pf-spec-value"><?php echo esc_html( $shelf_life ); ?></div>
						</div>
						<div class="pf-spec-item">
							<div class="pf-spec-label">NET WEIGHT / VOLUME</div>
							<div class="pf-spec-value"><?php echo esc_html( $net_weight ); ?></div>
						</div>
					</div>

					<div class="pf-spotlight-buttons">
						<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="pf-btn-pill-gray">
							&laquo; BACK TO ALL PRODUCTS
						</a>
						<button type="button" class="pf-btn-pill-navy" style="border:none;cursor:pointer;" data-open-qa-modal="true">
							REQUEST EXPORT QUOTE
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
