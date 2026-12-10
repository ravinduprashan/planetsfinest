<?php
/**
 * WooCommerce Product Archive / Shop Catalog Template
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$default_catalog = pf_get_default_products_catalog();
?>

<div class="pf-page-banner">
	<div class="pf-container">
		<h1>PLANET'S FINEST ORGANIC PRODUCTS</h1>
		<p>100% Certified Organic Export Collection from Our Sustainable Farms in Sri Lanka</p>
	</div>
</div>

<section class="pf-products-section" style="padding-top: 55px;">
	<div class="pf-container">
		<div class="pf-category-tabs" role="tablist">
			<button type="button" class="pf-tab-btn is-active" data-filter="all">ALL ORGANIC PRODUCTS</button>
			<button type="button" class="pf-tab-btn" data-filter="coconut-milk-cream">COCONUT MILK &amp; CREAM</button>
			<button type="button" class="pf-tab-btn" data-filter="coconut-oil">COCONUT OIL</button>
			<button type="button" class="pf-tab-btn" data-filter="flour-sugar">COCONUT FLOUR &amp; SUGAR</button>
			<button type="button" class="pf-tab-btn" data-filter="jackfruit-products">JACKFRUIT PRODUCTS</button>
			<button type="button" class="pf-tab-btn" data-filter="king-coconut-water">KING COCONUT WATER</button>
		</div>

		<div class="pf-product-grid" id="pf-product-grid">
			<?php
			$wc_query = new WP_Query(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 24,
					'post_status'    => 'publish',
					'orderby'        => 'menu_order title',
					'order'          => 'ASC',
				)
			);

			if ( $wc_query->have_posts() ) :
				while ( $wc_query->have_posts() ) :
					$wc_query->the_post();
					$prod_id   = get_the_ID();
					$terms     = get_the_terms( $prod_id, 'product_cat' );
					$cat_slugs = array();
					$cat_label = 'Organic Product';
					if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
						foreach ( $terms as $t ) {
							if ( 'uncategorized' !== $t->slug ) {
								$cat_slugs[] = $t->slug;
								$cat_label   = $t->name;
							}
						}
					}
					$thumb_url = get_the_post_thumbnail_url( $prod_id, 'large' );
					if ( ! $thumb_url ) {
						$fallback_asset = get_post_meta( $prod_id, '_pf_asset_image', true );
						$thumb_url      = $fallback_asset ? pf_asset_img( $fallback_asset ) : pf_asset_img( 'virgin-coconut-oil.jpg' );
					}
					$net_weight = pf_field( 'pf_net_weight', $prod_id, '' );
					?>
					<article class="pf-product-card" data-categories="<?php echo esc_attr( implode( ' ', $cat_slugs ) ); ?>">
						<a href="<?php the_permalink(); ?>" class="pf-product-thumb">
							<span class="pf-product-cat-pill"><?php echo esc_html( $cat_label ); ?></span>
							<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>">
						</a>
						<div class="pf-product-body">
							<div>
								<h3 class="pf-product-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="pf-product-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
							</div>
							<a href="<?php the_permalink(); ?>" class="pf-product-link">
								<span><?php echo $net_weight ? esc_html( $net_weight ) . ' — ' : ''; ?>VIEW SPECIFICATIONS</span>
								<span>&raquo;</span>
							</a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( $default_catalog as $prod ) :
					?>
					<article class="pf-product-card" data-categories="<?php echo esc_attr( $prod['cat_slug'] ); ?>">
						<div class="pf-product-thumb">
							<span class="pf-product-cat-pill"><?php echo esc_html( $prod['category'] ); ?></span>
							<img src="<?php echo esc_url( pf_asset_img( $prod['image'] ) ); ?>" alt="<?php echo esc_attr( $prod['title'] ); ?>">
						</div>
						<div class="pf-product-body">
							<div>
								<h3 class="pf-product-title"><?php echo esc_html( $prod['title'] ); ?></h3>
								<p class="pf-product-excerpt"><?php echo esc_html( $prod['excerpt'] ); ?></p>
							</div>
							<span class="pf-product-link"><?php echo esc_html( $prod['weight'] ); ?></span>
						</div>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<?php
get_footer();
