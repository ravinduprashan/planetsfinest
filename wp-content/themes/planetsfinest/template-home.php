<?php
/**
 * Template Name: Planet's Finest Home Page
 * Template Post Type: page
 *
 * Custom Home Page template with 3D Animated Product Hero, WooCommerce Product Tabs,
 * and full ACF field integration.
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$page_id = get_queried_object_id();
if ( ! $page_id ) {
	$page_id = (int) get_option( 'page_on_front' );
}

// -------------------------------------------------------------------------
// 1. HERO SECTION ACF FIELDS (with rich dummy data fallbacks)
// -------------------------------------------------------------------------
$hero_welcome_message  = pf_field( 'hero_welcome_message', $page_id, "WELCOME TO PLANET'S FINEST — NATURALLY, BETTER" );
$hero_title            = pf_field( 'hero_title', $page_id, 'Pure Certified Organic Ceylon Superfoods for the World' );
$hero_description      = pf_field( 'hero_description', $page_id, 'Harvested from sustainable organic tropical estates in Sri Lanka. Experience our 100% natural, cold-pressed Virgin Coconut Oil, King Coconut Water, Creamy Coconut Milk, Whipping Cream, and Young Jackfruit.' );
$hero_button_text      = pf_field( 'hero_button_text', $page_id, 'Explore Our Products' );
$hero_button_url       = pf_field( 'hero_button_url', $page_id, '#our-products' );
$hero_sec_button_text  = pf_field( 'hero_secondary_button_text', $page_id, "About Planet's Finest" );
$hero_sec_button_url   = pf_field( 'hero_secondary_button_url', $page_id, '#about-us' );
$hero_animation_style  = pf_field( 'hero_animation_style', $page_id, '3d_orbital' );

$default_catalog = pf_get_default_products_catalog();
$hero_3d_items   = array();

foreach ( $default_catalog as $i => $item ) {
	$idx              = $i + 1;
	$hero_3d_items[]  = array(
		'image'    => pf_image_field( "hero_3d_product_{$idx}_image", $page_id, $item['image'] ),
		'title'    => pf_field( "hero_3d_product_{$idx}_title", $page_id, $item['title'] ),
		'category' => pf_field( "hero_3d_product_{$idx}_category", $page_id, $item['category'] ),
		'badge'    => pf_field( "hero_3d_product_{$idx}_badge", $page_id, $item['badge'] ),
		'slug'     => $item['slug'],
	);
}

// -------------------------------------------------------------------------
// 2. ABOUT SECTION ACF FIELDS
// -------------------------------------------------------------------------
$about_title       = pf_field( 'about_title', $page_id, "Planet's Finest Leading Organic Products Exporter in Sri Lanka" );
$about_p1          = pf_field( 'about_paragraph_1', $page_id, "Planet's Finest is dedicated to bringing the purest, certified organic treasures from Sri Lanka's lush tropical estates directly to health-conscious kitchens and global food partners around the world. Guided by our promise — \"Naturally, Better\" — every harvest supports small-scale organic farmers and regenerative agriculture." );
$about_p2          = pf_field( 'about_paragraph_2', $page_id, 'From our cold-pressed Organic Virgin Coconut Oil and hydrating King Coconut Water to our culinary Coconut Whipping Cream, Gluten-Free Coconut Flour, Low-GI Coconut Sugar, and tender Young Jackfruit in Brine and BBQ Sauce, every product is crafted without artificial preservatives, colors, or flavors.' );
$about_img_main    = pf_image_field( 'about_image_main', $page_id, 'virgin-coconut-oil.jpg' );
$about_img_sec     = pf_image_field( 'about_image_secondary', $page_id, 'coconut-milk.jpg' );
$about_badge_num   = pf_field( 'about_badge_number', $page_id, '100%' );
$about_badge_text  = pf_field( 'about_badge_text', $page_id, 'Certified Organic' );

// -------------------------------------------------------------------------
// 3. PRODUCTS SHOWCASE ACF FIELDS
// -------------------------------------------------------------------------
$products_title    = pf_field( 'products_section_title', $page_id, "PLANET'S FINEST PRODUCTS" );
$products_subtitle = pf_field( 'products_section_subtitle', $page_id, 'Visit our amazing organic product collection, from our farms' );

// -------------------------------------------------------------------------
// 4. ORGANIC FOOD RECIPES ACF FIELDS
// -------------------------------------------------------------------------
$recipe_subtitle   = pf_field( 'recipe_subtitle', $page_id, 'Want to See More' );
$recipe_title      = pf_field( 'recipe_title', $page_id, 'Mouthwatering Organic Food Recipes' );
$recipe_desc       = pf_field( 'recipe_description', $page_id, "Discover how easy it is to prepare plant-based gourmet meals with Planet's Finest organic ingredients. From smokey pulled Organic Young Jackfruit BBQ Burgers and campfire tacos to dairy-free cupcakes topped with fluffy Organic Coconut Whipping Cream, our kitchen journals bring wholesome tropical flavor to your table." );
$recipe_s1_val     = pf_field( 'recipe_stat_1_value', $page_id, '15 Min' );
$recipe_s1_lbl     = pf_field( 'recipe_stat_1_label', $page_id, 'Cooking Time' );
$recipe_s2_val     = pf_field( 'recipe_stat_2_value', $page_id, '245 Cal' );
$recipe_s2_lbl     = pf_field( 'recipe_stat_2_label', $page_id, 'Energy' );
$recipe_s3_val     = pf_field( 'recipe_stat_3_value', $page_id, '4 People' );
$recipe_s3_lbl     = pf_field( 'recipe_stat_3_label', $page_id, 'Serving' );
$recipe_btn_text   = pf_field( 'recipe_button_text', $page_id, 'VIEW RECIPES' );
$recipe_btn_url    = pf_field( 'recipe_button_url', $page_id, home_url( '/recipe/' ) );
$recipe_img        = pf_image_field( 'recipe_featured_image', $page_id, 'jackfruit-bbq.jpg' );

// -------------------------------------------------------------------------
// 5. MOST VIEWED PRODUCT SPOTLIGHT ACF FIELDS
// -------------------------------------------------------------------------
$spot_heading      = pf_field( 'spotlight_section_heading', $page_id, 'MOST VIEWED PRODUCT' );
$spot_title        = pf_field( 'spotlight_product_title', $page_id, 'Organic King Coconut Water' );
$spot_desc         = pf_field( 'spotlight_product_description', $page_id, "Known exclusively in Sri Lanka as 'Thambili', our bright orange King Coconuts are hand-harvested at peak maturity for naturally occurring electrolytes, potassium, and bioactive enzymes. Bottled fresh at source with zero added sugar or preservatives." );
$spot_img          = pf_image_field( 'spotlight_product_image', $page_id, 'king-coconut-water.jpg' );
$spot_spec1_lbl    = pf_field( 'spotlight_spec_1_label', $page_id, 'INGREDIENTS' );
$spot_spec1_val    = pf_field( 'spotlight_spec_1_value', $page_id, '100% Natural Organic King Coconut Water' );
$spot_spec2_lbl    = pf_field( 'spotlight_spec_2_label', $page_id, 'PACKAGING' );
$spot_spec2_val    = pf_field( 'spotlight_spec_2_value', $page_id, 'Export Glass Bottles (BPA-Free Twist Cap)' );
$spot_spec3_lbl    = pf_field( 'spotlight_spec_3_label', $page_id, 'SHELF LIFE' );
$spot_spec3_val    = pf_field( 'spotlight_spec_3_value', $page_id, '2 Years (Ambient Storage)' );
$spot_spec4_lbl    = pf_field( 'spotlight_spec_4_label', $page_id, 'BOTTLE SIZE' );
$spot_spec4_val    = pf_field( 'spotlight_spec_4_value', $page_id, '350ml Glass Bottle (200ml, 250ml, 1000ml available)' );
$spot_shop_text    = pf_field( 'spotlight_shop_btn_text', $page_id, 'GO TO SHOP' );
$spot_shop_url     = pf_field( 'spotlight_shop_btn_url', $page_id, home_url( '/our-products/' ) );
$spot_view_text    = pf_field( 'spotlight_view_btn_text', $page_id, 'VIEW MORE' );
$spot_view_url     = pf_field( 'spotlight_view_btn_url', $page_id, home_url( '/product/organic-king-coconut-water/' ) );

// -------------------------------------------------------------------------
// 6. TESTIMONIALS & CERTIFICATIONS ACF FIELDS
// -------------------------------------------------------------------------
$testi_heading     = pf_field( 'testimonials_heading', $page_id, 'WHAT THEY SAY ABOUT US' );
$testimonials      = array(
	array(
		'quote'  => pf_field( 'testimonial_1_quote', $page_id, "Planet's Finest Organic Virgin Coconut Oil and Coconut Whipping Cream have transformed our organic bakery line. The aroma, purity, and consistent export quality are unmatched." ),
		'author' => pf_field( 'testimonial_1_author', $page_id, 'Emilie Dorata' ),
		'role'   => pf_field( 'testimonial_1_role', $page_id, 'Happy Customer — Organic Pastry Chef, France' ),
	),
	array(
		'quote'  => pf_field( 'testimonial_2_quote', $page_id, 'Their Young Jackfruit in BBQ Sauce and Brine are our top-selling plant-based meat alternatives across our European retail stores. Customers love the authentic texture and clean organic label.' ),
		'author' => pf_field( 'testimonial_2_author', $page_id, 'Colombo Nicomede' ),
		'role'   => pf_field( 'testimonial_2_role', $page_id, 'Happy Customer — Wholefoods Distributor, Germany' ),
	),
	array(
		'quote'  => pf_field( 'testimonial_3_quote', $page_id, "The 350ml Glass Bottle King Coconut Water from Planet's Finest tastes just like drinking fresh Thambili on a tropical beach in Sri Lanka. Truly naturally better!" ),
		'author' => pf_field( 'testimonial_3_author', $page_id, 'Walter Leone' ),
		'role'   => pf_field( 'testimonial_3_role', $page_id, 'Happy Customer — Wellness Retailer, UK' ),
	),
);
$cert_heading      = pf_field( 'certifications_heading', $page_id, 'OUR CERTIFICATIONS' );
$journals_heading  = pf_field( 'journals_heading', $page_id, 'MOST POPULAR JOURNAL & RECIPE POSTS' );
$journals_subtitle = pf_field( 'journals_subtitle', $page_id, "Explore culinary inspiration, nutritional guides, and sustainable farming stories from Planet's Finest" );
?>

<main id="primary" class="pf-main-content">

	<!-- =====================================================================
	     SECTION 1: HERO AREA WITH 3D ANIMATED PRODUCT ILLUSTRATIONS (ACF)
	     ===================================================================== -->
	<section class="pf-hero-3d" id="hero-3d" data-animation-style="<?php echo esc_attr( $hero_animation_style ); ?>">
		<!-- Ambient 3D Lighting & Perspective Grid -->
		<div class="pf-hero-ambient" aria-hidden="true">
			<div class="pf-ambient-orb pf-ambient-orb-1"></div>
			<div class="pf-ambient-orb pf-ambient-orb-2"></div>
			<div class="pf-ambient-orb pf-ambient-orb-3"></div>
			<div class="pf-hero-3d-floor"></div>
		</div>

		<!-- Floating 3D Product Background Mini-Illustrations -->
		<div class="pf-hero-bg-floaters" aria-hidden="true">
			<div class="pf-bg-floater pf-bg-floater-1"><img src="<?php echo esc_url( $hero_3d_items[0]['image'] ); ?>" alt=""></div>
			<div class="pf-bg-floater pf-bg-floater-2"><img src="<?php echo esc_url( $hero_3d_items[4]['image'] ); ?>" alt=""></div>
			<div class="pf-bg-floater pf-bg-floater-3"><img src="<?php echo esc_url( $hero_3d_items[6]['image'] ); ?>" alt=""></div>
			<div class="pf-bg-floater pf-bg-floater-4"><img src="<?php echo esc_url( $hero_3d_items[3]['image'] ); ?>" alt=""></div>
		</div>

		<div class="pf-hero-container">
			<!-- Left Column: ACF Welcome Message, Title, Description, Products CTA -->
			<div class="pf-hero-content">
				<div class="pf-hero-welcome-badge">
					<span class="pf-hero-welcome-dot"></span>
					<span><?php echo esc_html( $hero_welcome_message ); ?></span>
				</div>

				<h1 class="pf-hero-title">
					<?php echo esc_html( $hero_title ); ?>
				</h1>

				<p class="pf-hero-description">
					<?php echo esc_html( $hero_description ); ?>
				</p>

				<div class="pf-hero-actions">
					<a href="<?php echo esc_url( $hero_button_url ); ?>" class="pf-btn-primary">
						<span><?php echo esc_html( $hero_button_text ); ?></span>
						<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
					</a>
					<?php if ( ! empty( $hero_sec_button_text ) ) : ?>
						<a href="<?php echo esc_url( $hero_sec_button_url ); ?>" class="pf-btn-secondary">
							<?php echo esc_html( $hero_sec_button_text ); ?>
						</a>
					<?php endif; ?>
				</div>

				<div class="pf-hero-trust-badges">
					<div class="pf-hero-trust-item">
						<strong>100%</strong>
						<span>USDA &amp; EU Organic</span>
					</div>
					<div class="pf-hero-trust-item">
						<strong>8+</strong>
						<span>Signature Superfoods</span>
					</div>
					<div class="pf-hero-trust-item">
						<strong>Zero</strong>
						<span>Additives or Preservatives</span>
					</div>
				</div>
			</div>

			<!-- Right Column: Interactive 3D Product Illustrations Orbital Stage -->
			<div class="pf-hero-3d-stage-wrap">
				<div class="pf-hero-3d-scene" id="pf-3d-scene">
					<div class="pf-3d-pedestal" aria-hidden="true"></div>
					<?php foreach ( $hero_3d_items as $index => $hprod ) : ?>
						<div class="pf-3d-card <?php echo 0 === $index ? 'is-active' : ''; ?>"
						     data-index="<?php echo esc_attr( $index ); ?>"
						     data-title="<?php echo esc_attr( $hprod['title'] ); ?>">
							<span class="pf-3d-card-badge"><?php echo esc_html( $hprod['badge'] ); ?></span>
							<div class="pf-3d-card-img-box">
								<img src="<?php echo esc_url( $hprod['image'] ); ?>" alt="<?php echo esc_attr( $hprod['title'] ); ?>">
							</div>
							<div class="pf-3d-card-info">
								<div class="pf-3d-card-cat"><?php echo esc_html( $hprod['category'] ); ?></div>
								<div class="pf-3d-card-title"><?php echo esc_html( $hprod['title'] ); ?></div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<!-- 3D Carousel Navigation & Dots -->
				<div class="pf-3d-controls">
					<button type="button" class="pf-3d-nav-btn" id="pf-3d-prev" aria-label="Previous 3D Product">&#10094;</button>
					<div class="pf-3d-dots" id="pf-3d-dots">
						<?php foreach ( $hero_3d_items as $index => $hprod ) : ?>
							<button type="button"
							        class="pf-3d-dot <?php echo 0 === $index ? 'is-active' : ''; ?>"
							        data-index="<?php echo esc_attr( $index ); ?>"
							        aria-label="<?php echo esc_attr( $hprod['title'] ); ?>"></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="pf-3d-nav-btn" id="pf-3d-next" aria-label="Next 3D Product">&#10095;</button>
				</div>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     SECTION 2: ABOUT / INTRO SPLIT SECTION (Matching planetspick.com)
	     ===================================================================== -->
	<section class="pf-about-section" id="about-us">
		<div class="pf-container">
			<div class="pf-about-grid">
				<!-- Left Column: Layered Motion-FX Product Photography -->
				<div class="pf-about-images">
					<div class="pf-about-badge">
						<strong><?php echo esc_html( $about_badge_num ); ?></strong>
						<span><?php echo esc_html( $about_badge_text ); ?></span>
					</div>
					<div class="pf-about-img-main">
						<img src="<?php echo esc_url( $about_img_main ); ?>" alt="Planet's Finest Organic Virgin Coconut Oil">
					</div>
					<div class="pf-about-img-secondary">
						<img src="<?php echo esc_url( $about_img_sec ); ?>" alt="Planet's Finest Organic Coconut Milk">
					</div>
				</div>

				<!-- Right Column: Brand Mission & Export Intro -->
				<div class="pf-about-copy">
					<h2><?php echo esc_html( $about_title ); ?></h2>
					<p><?php echo esc_html( $about_p1 ); ?></p>
					<p><?php echo esc_html( $about_p2 ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     SECTION 3: PRODUCT SHOWCASE & CATEGORY TABS (WooCommerce + ACF)
	     ===================================================================== -->
	<section class="pf-products-section" id="our-products">
		<div class="pf-container">
			<div class="pf-section-header">
				<h2 class="pf-section-title"><?php echo esc_html( $products_title ); ?></h2>
				<p class="pf-section-subtitle">
					<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">
						<?php echo esc_html( $products_subtitle ); ?>
					</a>
				</p>
			</div>

			<!-- Horizontal Category Filter Tabs (matching planetspick.com) -->
			<div class="pf-category-tabs" role="tablist">
				<button type="button" class="pf-tab-btn is-active" data-filter="all">ALL ORGANIC PRODUCTS</button>
				<button type="button" class="pf-tab-btn" data-filter="coconut-milk-cream">COCONUT MILK &amp; CREAM</button>
				<button type="button" class="pf-tab-btn" data-filter="coconut-oil">COCONUT OIL</button>
				<button type="button" class="pf-tab-btn" data-filter="flour-sugar">COCONUT FLOUR &amp; SUGAR</button>
				<button type="button" class="pf-tab-btn" data-filter="jackfruit-products">JACKFRUIT PRODUCTS</button>
				<button type="button" class="pf-tab-btn" data-filter="king-coconut-water">KING COCONUT WATER</button>
			</div>

			<!-- 4-Column Product Grid -->
			<div class="pf-product-grid" id="pf-product-grid">
				<?php
				$wc_query = new WP_Query(
					array(
						'post_type'      => 'product',
						'posts_per_page' => 12,
						'post_status'    => 'publish',
						'orderby'        => 'menu_order title',
						'order'          => 'ASC',
					)
				);

				if ( $wc_query->have_posts() ) :
					while ( $wc_query->have_posts() ) :
						$wc_query->the_post();
						$prod_id    = get_the_ID();
						$terms      = get_the_terms( $prod_id, 'product_cat' );
						$cat_slugs  = array();
						$cat_label  = 'Organic Product';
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
									<p class="pf-product-excerpt">
										<?php echo esc_html( wp_trim_words( get_the_excerpt(), 16 ) ); ?>
									</p>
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
							<a href="<?php echo esc_url( home_url( '/product/' . $prod['slug'] . '/' ) ); ?>" class="pf-product-thumb">
								<span class="pf-product-cat-pill"><?php echo esc_html( $prod['category'] ); ?></span>
								<img src="<?php echo esc_url( pf_asset_img( $prod['image'] ) ); ?>" alt="<?php echo esc_attr( $prod['title'] ); ?>">
							</a>
							<div class="pf-product-body">
								<div>
									<h3 class="pf-product-title">
										<a href="<?php echo esc_url( home_url( '/product/' . $prod['slug'] . '/' ) ); ?>">
											<?php echo esc_html( $prod['title'] ); ?>
										</a>
									</h3>
									<p class="pf-product-excerpt"><?php echo esc_html( $prod['excerpt'] ); ?></p>
								</div>
								<a href="<?php echo esc_url( home_url( '/product/' . $prod['slug'] . '/' ) ); ?>" class="pf-product-link">
									<span><?php echo esc_html( $prod['weight'] ); ?> — VIEW MORE</span>
									<span>&raquo;</span>
								</a>
							</div>
						</article>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     SECTION 4: ORGANIC FOOD RECIPES SECTION (Matching planetspick.com)
	     ===================================================================== -->
	<section class="pf-recipes-section" id="organic-recipes">
		<div class="pf-container">
			<div class="pf-recipes-grid">
				<!-- Left Column: Playfair Italic Subtitle, Navy Heading, 3 Ice-Blue Stat Cards -->
				<div class="pf-recipes-copy">
					<div class="pf-recipe-subtitle"><?php echo esc_html( $recipe_subtitle ); ?></div>
					<h2 class="pf-recipe-title"><?php echo esc_html( $recipe_title ); ?></h2>
					<p class="pf-recipe-desc"><?php echo esc_html( $recipe_desc ); ?></p>

					<div class="pf-recipe-stats">
						<div class="pf-recipe-stat-card">
							<div class="pf-recipe-stat-val"><?php echo esc_html( $recipe_s1_val ); ?></div>
							<div class="pf-recipe-stat-label"><?php echo esc_html( $recipe_s1_lbl ); ?></div>
						</div>
						<div class="pf-recipe-stat-card">
							<div class="pf-recipe-stat-val"><?php echo esc_html( $recipe_s2_val ); ?></div>
							<div class="pf-recipe-stat-label"><?php echo esc_html( $recipe_s2_lbl ); ?></div>
						</div>
						<div class="pf-recipe-stat-card">
							<div class="pf-recipe-stat-val"><?php echo esc_html( $recipe_s3_val ); ?></div>
							<div class="pf-recipe-stat-label"><?php echo esc_html( $recipe_s3_lbl ); ?></div>
						</div>
					</div>

					<a href="<?php echo esc_url( $recipe_btn_url ); ?>" class="pf-btn-primary">
						<?php echo esc_html( $recipe_btn_text ); ?>
					</a>
				</div>

				<!-- Right Column: Featured Recipe Photography (Jackfruit BBQ Burgers & Tacos) -->
				<div class="pf-recipe-image-box">
					<img src="<?php echo esc_url( $recipe_img ); ?>" alt="<?php echo esc_attr( $recipe_title ); ?>">
				</div>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     SECTION 5: MOST VIEWED PRODUCT SPOTLIGHT (Matching planetspick.com)
	     ===================================================================== -->
	<section class="pf-spotlight-section" id="most-viewed-product">
		<div class="pf-container">
			<div class="pf-section-header">
				<h2 class="pf-section-title"><?php echo esc_html( $spot_heading ); ?></h2>
			</div>

			<div class="pf-spotlight-grid">
				<!-- Left Column: Product Bottle Showcase -->
				<div class="pf-spotlight-image-wrap">
					<img src="<?php echo esc_url( $spot_img ); ?>" alt="<?php echo esc_attr( $spot_title ); ?>">
				</div>

				<!-- Right Column: Product Title, Description, 2x2 Spec Grid, 2 Pill Buttons -->
				<div class="pf-spotlight-info">
					<h3><?php echo esc_html( $spot_title ); ?></h3>
					<p><?php echo esc_html( $spot_desc ); ?></p>

					<div class="pf-spec-grid">
						<div class="pf-spec-item">
							<div class="pf-spec-label"><?php echo esc_html( $spot_spec1_lbl ); ?></div>
							<div class="pf-spec-value"><?php echo esc_html( $spot_spec1_val ); ?></div>
						</div>
						<div class="pf-spec-item">
							<div class="pf-spec-label"><?php echo esc_html( $spot_spec2_lbl ); ?></div>
							<div class="pf-spec-value"><?php echo esc_html( $spot_spec2_val ); ?></div>
						</div>
						<div class="pf-spec-item">
							<div class="pf-spec-label"><?php echo esc_html( $spot_spec3_lbl ); ?></div>
							<div class="pf-spec-value"><?php echo esc_html( $spot_spec3_val ); ?></div>
						</div>
						<div class="pf-spec-item">
							<div class="pf-spec-label"><?php echo esc_html( $spot_spec4_lbl ); ?></div>
							<div class="pf-spec-value"><?php echo esc_html( $spot_spec4_val ); ?></div>
						</div>
					</div>

					<div class="pf-spotlight-buttons">
						<a href="<?php echo esc_url( $spot_shop_url ); ?>" class="pf-btn-pill-gray">
							<?php echo esc_html( $spot_shop_text ); ?>
						</a>
						<a href="<?php echo esc_url( $spot_view_url ); ?>" class="pf-btn-pill-navy">
							<?php echo esc_html( $spot_view_text ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     SECTION 6: TESTIMONIALS CAROUSEL (WHAT THEY SAY ABOUT US)
	     ===================================================================== -->
	<section class="pf-testimonials-section" id="testimonials">
		<div class="pf-container">
			<div class="pf-section-header">
				<h2 class="pf-section-title is-navy"><?php echo esc_html( $testi_heading ); ?></h2>
				<div class="pf-title-underline"></div>
			</div>

			<div class="pf-testimonial-slider" id="pf-testimonial-slider">
				<?php foreach ( $testimonials as $t_idx => $testi ) : ?>
					<div class="pf-testimonial-slide <?php echo 0 === $t_idx ? 'is-active' : ''; ?>" data-slide="<?php echo esc_attr( $t_idx ); ?>">
						<div class="pf-testimonial-quote-icon">&ldquo;</div>
						<p class="pf-testimonial-text"><?php echo esc_html( $testi['quote'] ); ?></p>
						<div class="pf-testimonial-author"><?php echo esc_html( $testi['author'] ); ?></div>
						<div class="pf-testimonial-role"><?php echo esc_html( $testi['role'] ); ?></div>
					</div>
				<?php endforeach; ?>

				<div class="pf-testimonial-dots">
					<?php foreach ( $testimonials as $t_idx => $testi ) : ?>
						<button type="button"
						        class="pf-testimonial-dot <?php echo 0 === $t_idx ? 'is-active' : ''; ?>"
						        data-slide="<?php echo esc_attr( $t_idx ); ?>"
						        aria-label="Testimonial <?php echo esc_attr( $t_idx + 1 ); ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     SECTION 7: MOST POPULAR JOURNAL & RECIPE POSTS
	     ===================================================================== -->
	<section class="pf-journals-section" id="journals-recipes">
		<div class="pf-container">
			<div class="pf-section-header">
				<h2 class="pf-section-title is-navy"><?php echo esc_html( $journals_heading ); ?></h2>
				<p class="pf-section-subtitle"><?php echo esc_html( $journals_subtitle ); ?></p>
			</div>

			<div class="pf-journal-grid">
				<?php
				$journal_posts = array(
					array(
						'title'   => 'Smokey Pulled Organic Jackfruit BBQ Burger & Campfire Tacos',
						'badge'   => 'JACKFRUIT',
						'image'   => pf_asset_img( 'jackfruit-bbq.jpg' ),
						'excerpt' => "Learn how to turn Planet's Finest Organic Young Jackfruit in BBQ Sauce into mouthwatering pulled plant-based burgers topped with crisp purple slaw on toasted brioche buns.",
						'url'     => home_url( '/recipe/' ),
					),
					array(
						'title'   => 'Fluffy Vegan Chocolate Cupcakes with Organic Coconut Whipping Cream',
						'badge'   => 'COCONUT RECIPES',
						'image'   => pf_asset_img( 'coconut-whipping-cream.jpg' ),
						'excerpt' => "Bake rich gluten-free cupcakes using Planet's Finest Organic Coconut Flour & Coconut Sugar, crowned with cloud-like peaks of dairy-free Organic Coconut Whipping Cream.",
						'url'     => home_url( '/recipe/' ),
					),
					array(
						'title'   => 'Why Cold-Pressed Organic Virgin Coconut Oil is Nature\'s Ultimate Superfood',
						'badge'   => 'COCONUT',
						'image'   => pf_asset_img( 'virgin-coconut-oil.jpg' ),
						'excerpt' => "Explore how Planet's Finest cold-presses fresh organic Ceylon coconut kernel to preserve natural MCTs, lauric acid, and delicate tropical aroma for cooking and wellness.",
						'url'     => home_url( '/journals/' ),
					),
				);

				foreach ( $journal_posts as $jpost ) :
					?>
					<article class="pf-journal-card">
						<a href="<?php echo esc_url( $jpost['url'] ); ?>" class="pf-journal-thumb">
							<span class="pf-journal-badge"><?php echo esc_html( $jpost['badge'] ); ?></span>
							<img src="<?php echo esc_url( $jpost['image'] ); ?>" alt="<?php echo esc_attr( $jpost['title'] ); ?>">
						</a>
						<div class="pf-journal-body">
							<div>
								<h3 class="pf-journal-title">
									<a href="<?php echo esc_url( $jpost['url'] ); ?>"><?php echo esc_html( $jpost['title'] ); ?></a>
								</h3>
								<p class="pf-journal-excerpt"><?php echo esc_html( $jpost['excerpt'] ); ?></p>
							</div>
							<a href="<?php echo esc_url( $jpost['url'] ); ?>" class="pf-journal-readmore">
								READ MORE &raquo;
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     SECTION 8: OUR CERTIFICATIONS (Matching planetspick.com)
	     ===================================================================== -->
	<section class="pf-certifications-section" id="our-certifications">
		<div class="pf-container">
			<div class="pf-section-header">
				<h2 class="pf-section-title is-navy"><?php echo esc_html( $cert_heading ); ?></h2>
			</div>

			<div class="pf-cert-grid">
				<div class="pf-cert-card">
					<div class="pf-cert-seal">USDA</div>
					<div class="pf-cert-name">USDA Organic</div>
					<div class="pf-cert-sub">100% Certified</div>
				</div>
				<div class="pf-cert-card">
					<div class="pf-cert-seal">EU</div>
					<div class="pf-cert-name">EU Organic</div>
					<div class="pf-cert-sub">European Standard</div>
				</div>
				<div class="pf-cert-card">
					<div class="pf-cert-seal">BRCGS</div>
					<div class="pf-cert-name">BRCGS Food</div>
					<div class="pf-cert-sub">Global Safety</div>
				</div>
				<div class="pf-cert-card">
					<div class="pf-cert-seal">ISO</div>
					<div class="pf-cert-name">SGS ISO 22000</div>
					<div class="pf-cert-sub">Food Management</div>
				</div>
				<div class="pf-cert-card">
					<div class="pf-cert-seal">HACCP</div>
					<div class="pf-cert-name">SGS HACCP</div>
					<div class="pf-cert-sub">Quality Assured</div>
				</div>
				<div class="pf-cert-card">
					<div class="pf-cert-seal">GMP</div>
					<div class="pf-cert-name">GMP &amp; FDA</div>
					<div class="pf-cert-sub">Export Registered</div>
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
