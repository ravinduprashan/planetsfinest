<?php
/**
 * Planet's Finest Theme Functions and ACF Field Definitions
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PF_THEME_VERSION', '1.0.0' );
define( 'PF_THEME_DIR', get_template_directory() );
define( 'PF_THEME_URI', get_template_directory_uri() );

/**
 * Immersive 3D Product Showcase (separate template: template-showcase.php, page /experience/).
 * Self-contained; does not alter the classic home template.
 */
require_once PF_THEME_DIR . '/inc/showcase/showcase-setup.php';

/**
 * Theme Setup
 */
function pf_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation (Planet\'s Finest)', 'planetsfinest' ),
			'footer'  => __( 'Footer Quick Links', 'planetsfinest' ),
		)
	);
}
add_action( 'after_setup_theme', 'pf_theme_setup' );

/**
 * Enqueue Google Fonts, Styles, and Scripts
 */
function pf_enqueue_assets() {
	wp_enqueue_style(
		'pf-google-fonts',
		'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;1,400&family=Playfair+Display:ital,wght@0,600;1,500;1,600&family=Roboto+Condensed:wght@400;600;700&family=Signika:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'pf-main-style',
		get_stylesheet_uri(),
		array( 'pf-google-fonts' ),
		PF_THEME_VERSION
	);

	wp_enqueue_script(
		'pf-main-js',
		PF_THEME_URI . '/assets/js/main.js',
		array(),
		PF_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'pf_enqueue_assets' );

/**
 * Helper: Get theme asset image URL
 */
function pf_asset_img( $filename ) {
	return esc_url( PF_THEME_URI . '/assets/images/' . ltrim( $filename, '/' ) );
}

/**
 * Helper: Safely fetch ACF field value with default fallback
 */
function pf_field( $name, $post_id = false, $default = '' ) {
	if ( ! $post_id ) {
		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			$front_id = (int) get_option( 'page_on_front' );
			if ( $front_id ) {
				$post_id = $front_id;
			}
		}
	}

	$val = null;
	if ( function_exists( 'get_field' ) ) {
		$val = get_field( $name, $post_id );
	}
	if ( empty( $val ) && $post_id ) {
		$meta = get_post_meta( $post_id, $name, true );
		if ( ! empty( $meta ) ) {
			$val = $meta;
		}
	}

	if ( empty( $val ) ) {
		return $default;
	}
	return $val;
}

/**
 * Helper: Resolve an ACF Image field (ID, array, or URL) to a usable image URL
 */
function pf_image_field( $name, $post_id = false, $default_asset_filename = '' ) {
	$default_url = $default_asset_filename ? pf_asset_img( $default_asset_filename ) : '';
	$val         = pf_field( $name, $post_id, '' );

	if ( empty( $val ) ) {
		return $default_url;
	}

	if ( is_array( $val ) && ! empty( $val['url'] ) ) {
		return esc_url( $val['url'] );
	}

	if ( is_numeric( $val ) ) {
		$img_url = wp_get_attachment_image_url( (int) $val, 'full' );
		if ( $img_url ) {
			return esc_url( $img_url );
		}
	}

	if ( is_string( $val ) && filter_var( $val, FILTER_VALIDATE_URL ) ) {
		return esc_url( $val );
	}

	return $default_url;
}

/**
 * Return the complete ACF Field Group Schema for Planet's Finest Home Page & Products
 */
function pf_get_home_acf_group_definition() {
	$fields = array(
		/* =====================================================================
		 * TAB 1: HERO AREA & 3D PRODUCT ILLUSTRATIONS
		 * ===================================================================== */
		array(
			'key'   => 'field_pf_tab_hero',
			'label' => '1. Hero & 3D Products',
			'name'  => '',
			'type'  => 'tab',
		),
		array(
			'key'           => 'field_pf_hero_welcome_message',
			'label'         => 'Hero Welcome Message (Badge)',
			'name'          => 'hero_welcome_message',
			'type'          => 'text',
			'instructions'  => 'Welcome badge text displayed at the top of the Hero section.',
			'default_value' => "WELCOME TO PLANET'S FINEST — NATURALLY, BETTER",
		),
		array(
			'key'           => 'field_pf_hero_title',
			'label'         => 'Hero Main Title',
			'name'          => 'hero_title',
			'type'          => 'text',
			'instructions'  => 'Primary headline inside the Hero area.',
			'default_value' => 'Pure Certified Organic Ceylon Superfoods for the World',
		),
		array(
			'key'           => 'field_pf_hero_description',
			'label'         => 'Hero Description',
			'name'          => 'hero_description',
			'type'          => 'textarea',
			'rows'          => 3,
			'instructions'  => 'Welcome description paragraph below the Hero title.',
			'default_value' => 'Harvested from sustainable organic tropical estates in Sri Lanka. Experience our 100% natural, cold-pressed Virgin Coconut Oil, King Coconut Water, Creamy Coconut Milk, Whipping Cream, and Young Jackfruit.',
		),
		array(
			'key'           => 'field_pf_hero_button_text',
			'label'         => 'Hero Products Button Text',
			'name'          => 'hero_button_text',
			'type'          => 'text',
			'default_value' => 'Explore Our Products',
		),
		array(
			'key'           => 'field_pf_hero_button_url',
			'label'         => 'Hero Products Button URL',
			'name'          => 'hero_button_url',
			'type'          => 'text',
			'default_value' => '#our-products',
		),
		array(
			'key'           => 'field_pf_hero_secondary_button_text',
			'label'         => 'Hero Secondary Button Text',
			'name'          => 'hero_secondary_button_text',
			'type'          => 'text',
			'default_value' => 'About Planet\'s Finest',
		),
		array(
			'key'           => 'field_pf_hero_secondary_button_url',
			'label'         => 'Hero Secondary Button URL',
			'name'          => 'hero_secondary_button_url',
			'type'          => 'text',
			'default_value' => '#about-us',
		),
		array(
			'key'           => 'field_pf_hero_animation_style',
			'label'         => '3D Background Illustration Style',
			'name'          => 'hero_animation_style',
			'type'          => 'select',
			'choices'       => array(
				'3d_orbital'  => '3D Orbital Product Carousel + Floating 3D Background Products',
				'3d_floating' => '3D Parallax Floating Product Showcase',
			),
			'default_value' => '3d_orbital',
		),
	);

	// 8 3D Product Background Slots in Hero (ACF Free compatible!)
	$hero_products_defaults = array(
		1 => array( 'Organic Virgin Coconut Oil', 'Coconut Oil', 'Cold Pressed' ),
		2 => array( 'King Coconut Water', 'Beverages', '100% Natural' ),
		3 => array( 'Organic Coconut Milk', 'Coconut Milk & Cream', 'Rich & Creamy' ),
		4 => array( 'Organic Coconut Whipping Cream', 'Coconut Milk & Cream', 'Dairy Free' ),
		5 => array( 'Young Jackfruit in BBQ Sauce', 'Jackfruit Products', 'Ready to Eat' ),
		6 => array( 'Young Jackfruit in Brine', 'Jackfruit Products', 'Plant Meat' ),
		7 => array( 'Organic Coconut Sugar', 'Flour & Sugar', 'Unrefined' ),
		8 => array( 'Organic Coconut Flour', 'Flour & Sugar', 'Gluten Free' ),
	);

	foreach ( $hero_products_defaults as $idx => $pinfo ) {
		$fields[] = array(
			'key'           => "field_pf_hero_3d_product_{$idx}_image",
			'label'         => "3D Hero Product #{$idx} Image",
			'name'          => "hero_3d_product_{$idx}_image",
			'type'          => 'image',
			'return_format' => 'url',
			'preview_size'  => 'medium',
		);
		$fields[] = array(
			'key'           => "field_pf_hero_3d_product_{$idx}_title",
			'label'         => "3D Hero Product #{$idx} Title",
			'name'          => "hero_3d_product_{$idx}_title",
			'type'          => 'text',
			'default_value' => $pinfo[0],
		);
		$fields[] = array(
			'key'           => "field_pf_hero_3d_product_{$idx}_category",
			'label'         => "3D Hero Product #{$idx} Category Label",
			'name'          => "hero_3d_product_{$idx}_category",
			'type'          => 'text',
			'default_value' => $pinfo[1],
		);
		$fields[] = array(
			'key'           => "field_pf_hero_3d_product_{$idx}_badge",
			'label'         => "3D Hero Product #{$idx} 3D Badge",
			'name'          => "hero_3d_product_{$idx}_badge",
			'type'          => 'text',
			'default_value' => $pinfo[2],
		);
	}

	/* =====================================================================
	 * TAB 2: ABOUT US SPLIT SECTION
	 * ===================================================================== */
	$fields = array_merge(
		$fields,
		array(
			array(
				'key'   => 'field_pf_tab_about',
				'label' => '2. About Us Section',
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'           => 'field_pf_about_title',
				'label'         => 'About Section Heading',
				'name'          => 'about_title',
				'type'          => 'text',
				'default_value' => "Planet's Finest Leading Organic Products Exporter in Sri Lanka",
			),
			array(
				'key'           => 'field_pf_about_paragraph_1',
				'label'         => 'About Paragraph 1',
				'name'          => 'about_paragraph_1',
				'type'          => 'textarea',
				'rows'          => 4,
				'default_value' => "Planet's Finest is dedicated to bringing the purest, certified organic treasures from Sri Lanka's lush tropical estates directly to health-conscious kitchens and global food partners around the world. Guided by our promise — \"Naturally, Better\" — every harvest supports small-scale organic farmers and regenerative agriculture.",
			),
			array(
				'key'           => 'field_pf_about_paragraph_2',
				'label'         => 'About Paragraph 2',
				'name'          => 'about_paragraph_2',
				'type'          => 'textarea',
				'rows'          => 4,
				'default_value' => 'From our cold-pressed Organic Virgin Coconut Oil and hydrating King Coconut Water to our culinary Coconut Whipping Cream, Gluten-Free Coconut Flour, Low-GI Coconut Sugar, and tender Young Jackfruit in Brine and BBQ Sauce, every product is crafted without artificial preservatives, colors, or flavors.',
			),
			array(
				'key'           => 'field_pf_about_image_main',
				'label'         => 'About Main Layered Image',
				'name'          => 'about_image_main',
				'type'          => 'image',
				'return_format' => 'url',
			),
			array(
				'key'           => 'field_pf_about_image_secondary',
				'label'         => 'About Secondary Floating Image',
				'name'          => 'about_image_secondary',
				'type'          => 'image',
				'return_format' => 'url',
			),
			array(
				'key'           => 'field_pf_about_badge_number',
				'label'         => 'About Floating Badge Title',
				'name'          => 'about_badge_number',
				'type'          => 'text',
				'default_value' => '100%',
			),
			array(
				'key'           => 'field_pf_about_badge_text',
				'label'         => 'About Floating Badge Subtitle',
				'name'          => 'about_badge_text',
				'type'          => 'text',
				'default_value' => 'Certified Organic',
			),

			/* =====================================================================
			 * TAB 3: PRODUCT SHOWCASE SECTION
			 * ===================================================================== */
			array(
				'key'   => 'field_pf_tab_products',
				'label' => '3. Products Showcase',
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'           => 'field_pf_products_section_title',
				'label'         => 'Products Section Heading',
				'name'          => 'products_section_title',
				'type'          => 'text',
				'default_value' => "PLANET'S FINEST PRODUCTS",
			),
			array(
				'key'           => 'field_pf_products_section_subtitle',
				'label'         => 'Products Section Subtitle',
				'name'          => 'products_section_subtitle',
				'type'          => 'text',
				'default_value' => 'Visit our amazing organic product collection, from our farms',
			),

			/* =====================================================================
			 * TAB 4: ORGANIC FOOD RECIPES SECTION
			 * ===================================================================== */
			array(
				'key'   => 'field_pf_tab_recipes',
				'label' => '4. Organic Recipes Section',
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'           => 'field_pf_recipe_subtitle',
				'label'         => 'Recipe Italic Subtitle',
				'name'          => 'recipe_subtitle',
				'type'          => 'text',
				'default_value' => 'Want to See More',
			),
			array(
				'key'           => 'field_pf_recipe_title',
				'label'         => 'Recipe Main Heading',
				'name'          => 'recipe_title',
				'type'          => 'text',
				'default_value' => 'Mouthwatering Organic Food Recipes',
			),
			array(
				'key'           => 'field_pf_recipe_description',
				'label'         => 'Recipe Description',
				'name'          => 'recipe_description',
				'type'          => 'textarea',
				'rows'          => 4,
				'default_value' => "Discover how easy it is to prepare plant-based gourmet meals with Planet's Finest organic ingredients. From smokey pulled Organic Young Jackfruit BBQ Burgers and campfire tacos to dairy-free cupcakes topped with fluffy Organic Coconut Whipping Cream, our kitchen journals bring wholesome tropical flavor to your table.",
			),
			array(
				'key'           => 'field_pf_recipe_stat_1_value',
				'label'         => 'Stat Card 1 Value',
				'name'          => 'recipe_stat_1_value',
				'type'          => 'text',
				'default_value' => '15 Min',
			),
			array(
				'key'           => 'field_pf_recipe_stat_1_label',
				'label'         => 'Stat Card 1 Label',
				'name'          => 'recipe_stat_1_label',
				'type'          => 'text',
				'default_value' => 'Cooking Time',
			),
			array(
				'key'           => 'field_pf_recipe_stat_2_value',
				'label'         => 'Stat Card 2 Value',
				'name'          => 'recipe_stat_2_value',
				'type'          => 'text',
				'default_value' => '245 Cal',
			),
			array(
				'key'           => 'field_pf_recipe_stat_2_label',
				'label'         => 'Stat Card 2 Label',
				'name'          => 'recipe_stat_2_label',
				'type'          => 'text',
				'default_value' => 'Energy',
			),
			array(
				'key'           => 'field_pf_recipe_stat_3_value',
				'label'         => 'Stat Card 3 Value',
				'name'          => 'recipe_stat_3_value',
				'type'          => 'text',
				'default_value' => '4 People',
			),
			array(
				'key'           => 'field_pf_recipe_stat_3_label',
				'label'         => 'Stat Card 3 Label',
				'name'          => 'recipe_stat_3_label',
				'type'          => 'text',
				'default_value' => 'Serving',
			),
			array(
				'key'           => 'field_pf_recipe_button_text',
				'label'         => 'Recipe Button Text',
				'name'          => 'recipe_button_text',
				'type'          => 'text',
				'default_value' => 'VIEW RECIPES',
			),
			array(
				'key'           => 'field_pf_recipe_button_url',
				'label'         => 'Recipe Button URL',
				'name'          => 'recipe_button_url',
				'type'          => 'text',
				'default_value' => '#journals-recipes',
			),
			array(
				'key'           => 'field_pf_recipe_featured_image',
				'label'         => 'Recipe Showcase Image',
				'name'          => 'recipe_featured_image',
				'type'          => 'image',
				'return_format' => 'url',
			),

			/* =====================================================================
			 * TAB 5: MOST VIEWED PRODUCT SPOTLIGHT
			 * ===================================================================== */
			array(
				'key'   => 'field_pf_tab_spotlight',
				'label' => '5. Most Viewed Product',
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'           => 'field_pf_spotlight_section_heading',
				'label'         => 'Spotlight Section Heading',
				'name'          => 'spotlight_section_heading',
				'type'          => 'text',
				'default_value' => 'MOST VIEWED PRODUCT',
			),
			array(
				'key'           => 'field_pf_spotlight_product_title',
				'label'         => 'Spotlight Product Title',
				'name'          => 'spotlight_product_title',
				'type'          => 'text',
				'default_value' => 'Organic King Coconut Water',
			),
			array(
				'key'           => 'field_pf_spotlight_product_description',
				'label'         => 'Spotlight Product Description',
				'name'          => 'spotlight_product_description',
				'type'          => 'textarea',
				'rows'          => 4,
				'default_value' => "Known exclusively in Sri Lanka as 'Thambili', our bright orange King Coconuts are hand-harvested at peak maturity for naturally occurring electrolytes, potassium, and bioactive enzymes. Bottled fresh at source with zero added sugar or preservatives.",
			),
			array(
				'key'           => 'field_pf_spotlight_product_image',
				'label'         => 'Spotlight Product Image',
				'name'          => 'spotlight_product_image',
				'type'          => 'image',
				'return_format' => 'url',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_1_label',
				'label'         => 'Spec 1 Label',
				'name'          => 'spotlight_spec_1_label',
				'type'          => 'text',
				'default_value' => 'INGREDIENTS',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_1_value',
				'label'         => 'Spec 1 Value',
				'name'          => 'spotlight_spec_1_value',
				'type'          => 'text',
				'default_value' => '100% Natural Organic King Coconut Water',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_2_label',
				'label'         => 'Spec 2 Label',
				'name'          => 'spotlight_spec_2_label',
				'type'          => 'text',
				'default_value' => 'PACKAGING',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_2_value',
				'label'         => 'Spec 2 Value',
				'name'          => 'spotlight_spec_2_value',
				'type'          => 'text',
				'default_value' => 'Export Glass Bottles (BPA-Free Twist Cap)',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_3_label',
				'label'         => 'Spec 3 Label',
				'name'          => 'spotlight_spec_3_label',
				'type'          => 'text',
				'default_value' => 'SHELF LIFE',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_3_value',
				'label'         => 'Spec 3 Value',
				'name'          => 'spotlight_spec_3_value',
				'type'          => 'text',
				'default_value' => '2 Years (Ambient Storage)',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_4_label',
				'label'         => 'Spec 4 Label',
				'name'          => 'spotlight_spec_4_label',
				'type'          => 'text',
				'default_value' => 'BOTTLE SIZE',
			),
			array(
				'key'           => 'field_pf_spotlight_spec_4_value',
				'label'         => 'Spec 4 Value',
				'name'          => 'spotlight_spec_4_value',
				'type'          => 'text',
				'default_value' => '350ml Glass Bottle (200ml, 250ml, 1000ml available)',
			),
			array(
				'key'           => 'field_pf_spotlight_shop_btn_text',
				'label'         => 'Go To Shop Button Text',
				'name'          => 'spotlight_shop_btn_text',
				'type'          => 'text',
				'default_value' => 'GO TO SHOP',
			),
			array(
				'key'           => 'field_pf_spotlight_shop_btn_url',
				'label'         => 'Go To Shop Button URL',
				'name'          => 'spotlight_shop_btn_url',
				'type'          => 'text',
				'default_value' => '#our-products',
			),
			array(
				'key'           => 'field_pf_spotlight_view_btn_text',
				'label'         => 'View More Button Text',
				'name'          => 'spotlight_view_btn_text',
				'type'          => 'text',
				'default_value' => 'VIEW MORE',
			),
			array(
				'key'           => 'field_pf_spotlight_view_btn_url',
				'label'         => 'View More Button URL',
				'name'          => 'spotlight_view_btn_url',
				'type'          => 'text',
				'default_value' => '',
			),

			/* =====================================================================
			 * TAB 6: TESTIMONIALS & CERTIFICATIONS
			 * ===================================================================== */
			array(
				'key'   => 'field_pf_tab_testimonials',
				'label' => '6. Testimonials & Certifications',
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'           => 'field_pf_testimonials_heading',
				'label'         => 'Testimonials Section Heading',
				'name'          => 'testimonials_heading',
				'type'          => 'text',
				'default_value' => 'WHAT THEY SAY ABOUT US',
			),
			array(
				'key'           => 'field_pf_testimonial_1_quote',
				'label'         => 'Testimonial 1 Quote',
				'name'          => 'testimonial_1_quote',
				'type'          => 'textarea',
				'rows'          => 3,
				'default_value' => "Planet's Finest Organic Virgin Coconut Oil and Coconut Whipping Cream have transformed our organic bakery line. The aroma, purity, and consistent export quality are unmatched.",
			),
			array(
				'key'           => 'field_pf_testimonial_1_author',
				'label'         => 'Testimonial 1 Author Name',
				'name'          => 'testimonial_1_author',
				'type'          => 'text',
				'default_value' => 'Emilie Dorata',
			),
			array(
				'key'           => 'field_pf_testimonial_1_role',
				'label'         => 'Testimonial 1 Author Role',
				'name'          => 'testimonial_1_role',
				'type'          => 'text',
				'default_value' => 'Happy Customer — Organic Pastry Chef, France',
			),
			array(
				'key'           => 'field_pf_testimonial_2_quote',
				'label'         => 'Testimonial 2 Quote',
				'name'          => 'testimonial_2_quote',
				'type'          => 'textarea',
				'rows'          => 3,
				'default_value' => 'Their Young Jackfruit in BBQ Sauce and Brine are our top-selling plant-based meat alternatives across our European retail stores. Customers love the authentic texture and clean organic label.',
			),
			array(
				'key'           => 'field_pf_testimonial_2_author',
				'label'         => 'Testimonial 2 Author Name',
				'name'          => 'testimonial_2_author',
				'type'          => 'text',
				'default_value' => 'Colombo Nicomede',
			),
			array(
				'key'           => 'field_pf_testimonial_2_role',
				'label'         => 'Testimonial 2 Author Role',
				'name'          => 'testimonial_2_role',
				'type'          => 'text',
				'default_value' => 'Happy Customer — Wholefoods Distributor, Germany',
			),
			array(
				'key'           => 'field_pf_testimonial_3_quote',
				'label'         => 'Testimonial 3 Quote',
				'name'          => 'testimonial_3_quote',
				'type'          => 'textarea',
				'rows'          => 3,
				'default_value' => "The 350ml Glass Bottle King Coconut Water from Planet's Finest tastes just like drinking fresh Thambili on a tropical beach in Sri Lanka. Truly naturally better!",
			),
			array(
				'key'           => 'field_pf_testimonial_3_author',
				'label'         => 'Testimonial 3 Author Name',
				'name'          => 'testimonial_3_author',
				'type'          => 'text',
				'default_value' => 'Walter Leone',
			),
			array(
				'key'           => 'field_pf_testimonial_3_role',
				'label'         => 'Testimonial 3 Author Role',
				'name'          => 'testimonial_3_role',
				'type'          => 'text',
				'default_value' => 'Happy Customer — Wellness Retailer, UK',
			),
			array(
				'key'           => 'field_pf_certifications_heading',
				'label'         => 'Certifications Section Heading',
				'name'          => 'certifications_heading',
				'type'          => 'text',
				'default_value' => 'OUR CERTIFICATIONS',
			),

			/* =====================================================================
			 * TAB 7: JOURNALS & FOOTER CONTACT
			 * ===================================================================== */
			array(
				'key'   => 'field_pf_tab_journals_footer',
				'label' => '7. Journals & Footer Info',
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'           => 'field_pf_journals_heading',
				'label'         => 'Journals Section Heading',
				'name'          => 'journals_heading',
				'type'          => 'text',
				'default_value' => 'MOST POPULAR JOURNAL & RECIPE POSTS',
			),
			array(
				'key'           => 'field_pf_journals_subtitle',
				'label'         => 'Journals Section Subtitle',
				'name'          => 'journals_subtitle',
				'type'          => 'text',
				'default_value' => 'Explore culinary inspiration, nutritional guides, and sustainable farming stories from Planet\'s Finest',
			),
			array(
				'key'           => 'field_pf_footer_company_name',
				'label'         => 'Footer Company Name',
				'name'          => 'footer_company_name',
				'type'          => 'text',
				'default_value' => "Planet's Finest Holdings (Pvt) Ltd",
			),
			array(
				'key'           => 'field_pf_footer_address',
				'label'         => 'Footer Address',
				'name'          => 'footer_address',
				'type'          => 'text',
				'default_value' => 'Coconut Triangle Organic Estate, Kurunegala 60000, Sri Lanka',
			),
			array(
				'key'           => 'field_pf_footer_phone_1',
				'label'         => 'Footer Phone 1',
				'name'          => 'footer_phone_1',
				'type'          => 'text',
				'default_value' => '+94 112 465 735',
			),
			array(
				'key'           => 'field_pf_footer_phone_2',
				'label'         => 'Footer Phone 2',
				'name'          => 'footer_phone_2',
				'type'          => 'text',
				'default_value' => '+94 773 699 366',
			),
			array(
				'key'           => 'field_pf_footer_email',
				'label'         => 'Footer Email',
				'name'          => 'footer_email',
				'type'          => 'text',
				'default_value' => 'sales@planetsfinest.com',
			),
		)
	);

	return array(
		'key'                   => 'group_planetsfinest_homepage',
		'title'                 => "Planet's Finest — Home Page & 3D Hero Settings",
		'fields'                => $fields,
		'location'              => array(
			array(
				array(
					'param'    => 'page_type',
					'operator' => '==',
					'value'    => 'front_page',
				),
			),
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'template-home.php',
				),
			),
		),
		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Return ACF Field Group Schema for WooCommerce Products (Specifications)
 */
function pf_get_product_acf_group_definition() {
	return array(
		'key'      => 'group_planetsfinest_product_specs',
		'title'    => "Planet's Finest — Product Export Specifications",
		'fields'   => array(
			array(
				'key'           => 'field_pf_prod_net_weight',
				'label'         => 'Net Weight / Volume',
				'name'          => 'pf_net_weight',
				'type'          => 'text',
				'default_value' => '400g / 400ml',
			),
			array(
				'key'           => 'field_pf_prod_ingredients',
				'label'         => 'Organic Ingredients',
				'name'          => 'pf_ingredients',
				'type'          => 'text',
				'default_value' => '100% Certified Organic Ingredients',
			),
			array(
				'key'           => 'field_pf_prod_packaging',
				'label'         => 'Packaging Options',
				'name'          => 'pf_packaging',
				'type'          => 'text',
				'default_value' => 'Retail Can / Glass Jar / Stand-up Pouch & Bulk Export',
			),
			array(
				'key'           => 'field_pf_prod_shelf_life',
				'label'         => 'Shelf Life',
				'name'          => 'pf_shelf_life',
				'type'          => 'text',
				'default_value' => '24 Months from Manufacture',
			),
			array(
				'key'           => 'field_pf_prod_badge',
				'label'         => 'Highlight Badge',
				'name'          => 'pf_badge',
				'type'          => 'text',
				'default_value' => '100% Organic',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'product',
				),
			),
		),
		'active'   => true,
	);
}

/**
 * Register ACF Local Field Groups on acf/init
 */
function pf_register_acf_field_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( pf_get_home_acf_group_definition() );
	acf_add_local_field_group( pf_get_product_acf_group_definition() );
}
add_action( 'acf/init', 'pf_register_acf_field_groups' );

/**
 * Default catalog data for the 8 uploaded Planet's Finest products
 */
function pf_get_default_products_catalog() {
	return array(
		array(
			'slug'        => 'organic-virgin-coconut-oil',
			'title'       => 'Organic Virgin Coconut Oil',
			'category'    => 'Coconut Oil',
			'cat_slug'    => 'coconut-oil',
			'badge'       => 'Cold Pressed',
			'weight'      => '500ml Glass Jar',
			'image'       => 'virgin-coconut-oil.jpg',
			'ingredients' => '100% Certified Organic Cold-Pressed Fresh Coconut Kernel',
			'packaging'   => '200ml, 350ml, 500ml, 1000ml Glass Jars & Bulk Drums',
			'shelf_life'  => '24 Months (Ambient)',
			'excerpt'     => 'Cold-pressed from fresh organic Ceylon coconuts within hours of harvest. Rich in lauric acid, MCTs, and natural tropical aroma.',
		),
		array(
			'slug'        => 'organic-king-coconut-water',
			'title'       => 'King Coconut Water',
			'category'    => 'King Coconut Water',
			'cat_slug'    => 'king-coconut-water',
			'badge'       => '100% Natural',
			'weight'      => '350ml Glass Bottle',
			'image'       => 'king-coconut-water.jpg',
			'ingredients' => '100% Natural Organic King Coconut Water (Thambili)',
			'packaging'   => '350ml Export Glass Bottles (200ml, 250ml, 1000ml available)',
			'shelf_life'  => '24 Months (Ambient)',
			'excerpt'     => 'Pure hydrating Ceylon King Coconut (Thambili) water packed with natural electrolytes, potassium, and zero added sugars.',
		),
		array(
			'slug'        => 'organic-coconut-milk',
			'title'       => 'Organic Coconut Milk',
			'category'    => 'Coconut Milk & Cream',
			'cat_slug'    => 'coconut-milk-cream',
			'badge'       => 'Rich & Creamy',
			'weight'      => '400ml BPA-Free Can',
			'image'       => 'coconut-milk.jpg',
			'ingredients' => 'Organic Coconut Kernel Extract, Purified Water',
			'packaging'   => '400ml Retail Cans & 20L Aseptic Bulk Bags',
			'shelf_life'  => '24 Months',
			'excerpt'     => 'Velvety first-press organic coconut milk with no guar gum, stabilizers, or artificial thickeners. Ideal for curries, smoothies, and soups.',
		),
		array(
			'slug'        => 'organic-coconut-whipping-cream',
			'title'       => 'Organic Coconut Whipping Cream',
			'category'    => 'Coconut Milk & Cream',
			'cat_slug'    => 'coconut-milk-cream',
			'badge'       => 'Dairy Free',
			'weight'      => '400ml BPA-Free Can',
			'image'       => 'coconut-whipping-cream.jpg',
			'ingredients' => 'High-Fat Organic Coconut Cream (No Sweeteners or Colours Added)',
			'packaging'   => '400ml Retail Cans',
			'shelf_life'  => '24 Months',
			'excerpt'     => 'Whips in minutes into light, luscious dairy-free peaks. Perfect for vegan cupcakes, desserts, fruit bowls, and specialty coffee.',
		),
		array(
			'slug'        => 'organic-young-jackfruit-bbq-sauce',
			'title'       => 'Organic Young Jackfruit in BBQ Sauce',
			'category'    => 'Jackfruit Products',
			'cat_slug'    => 'jackfruit-products',
			'badge'       => 'Plant Burger Ready',
			'weight'      => 'Net Weight 400g',
			'image'       => 'jackfruit-bbq.jpg',
			'ingredients' => 'Organic Young Green Jackfruit, Organic Smokey BBQ Sauce & Spices',
			'packaging'   => '400g Easy-Open Retail Cans',
			'shelf_life'  => '24 Months',
			'excerpt'     => 'Tender pulled young jackfruit marinated in rich organic smokey BBQ sauce. Heat and serve in burgers, sliders, tacos, or wraps.',
		),
		array(
			'slug'        => 'organic-young-jackfruit-brine',
			'title'       => 'Organic Young Jackfruit in Brine',
			'category'    => 'Jackfruit Products',
			'cat_slug'    => 'jackfruit-products',
			'badge'       => 'Vegan Meat',
			'weight'      => 'Net Weight 400g',
			'image'       => 'jackfruit-brine.jpg',
			'ingredients' => 'Organic Young Jackfruit, Water, Sea Salt, Organic Lime Juice',
			'packaging'   => '400g Retail Cans & 3kg Foodservice Tins',
			'shelf_life'  => '24 Months',
			'excerpt'     => 'Harvested young for a neutral flavor and meaty shredded texture that absorbs marinades, curries, stir-fries, and taco seasonings effortlessly.',
		),
		array(
			'slug'        => 'organic-coconut-sugar',
			'title'       => 'Organic Coconut Sugar',
			'category'    => 'Flour & Sugar',
			'cat_slug'    => 'flour-sugar',
			'badge'       => 'Low GI Sweetener',
			'weight'      => '200g Resealable Pouch',
			'image'       => 'coconut-sugar.jpg',
			'ingredients' => '100% Pure Organic Coconut Blossom Nectar Crystals',
			'packaging'   => '200g, 500g Stand-up Pouches & 25kg Kraft Bags',
			'shelf_life'  => '24 Months',
			'excerpt'     => 'Unrefined golden crystals Kettle-crafted from hand-tapped organic coconut blossom nectar. Rich caramel notes with a naturally low glycemic index.',
		),
		array(
			'slug'        => 'organic-coconut-flour',
			'title'       => 'Organic Coconut Flour',
			'category'    => 'Flour & Sugar',
			'cat_slug'    => 'flour-sugar',
			'badge'       => 'Gluten Free',
			'weight'      => '300g Resealable Pouch',
			'image'       => 'coconut-flour.jpg',
			'ingredients' => '100% Organic Defatted & Finely Milled Fresh Coconut Meat',
			'packaging'   => '300g, 500g Stand-up Pouches & 25kg Bulk Sacks',
			'shelf_life'  => '24 Months',
			'excerpt'     => 'High-fiber, grain-free, and keto-friendly organic flour stone-milled from dried coconut kernel. Naturally sweet and ideal for gluten-free baking.',
		),
	);
}
