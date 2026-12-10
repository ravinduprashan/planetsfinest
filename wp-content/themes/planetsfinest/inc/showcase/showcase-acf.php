<?php
/**
 * Immersive Showcase — ACF Field Group registration & page content seeder.
 *
 * Registers an ACF-Free-compatible Local Field Group attached to pages using
 * "Immersive Product Showcase" (template-showcase.php) with clean tabs:
 *   - Tab 1: Hero & Manifesto
 *   - Tabs 2–9: Product 1 through Product 8 (one tab per scene)
 *   - Tab 10: Finale, Closing & Contact
 *
 * Also provides pf_showcase_seed_acf_fields( $page_id ) to populate all ACF
 * fields (including Media Library image attachments) inside the page.
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the default copy for Hero, Manifesto, Finale, Closing & Contact.
 */
function pf_showcase_default_site_copy() {
	$front_id = (int) get_option( 'page_on_front' );
	return array(
		'eyebrow'                => 'Certified organic · Sri Lanka',
		'title_a'                => 'Naturally,',
		'title_b'                => 'Better.',
		'lede'                   => 'Eight superfoods from the coconut triangle of Ceylon — told one scene at a time.',
		'hero_cta_text'          => 'Begin the journey',
		'manifesto_eyebrow'      => 'Our promise',
		'manifesto'              => 'Every jar, can and pouch begins on a small organic estate in Sri Lanka. Hand-harvested, pressed at dawn, and sealed without preservatives, colours or compromise — so what reaches your kitchen is simply the fruit, at its finest.',
		'stat_1_val'             => '8',
		'stat_1_suffix'          => '',
		'stat_1_lbl'             => 'Signature superfoods',
		'stat_2_val'             => '100',
		'stat_2_suffix'          => '%',
		'stat_2_lbl'             => 'Certified organic',
		'stat_3_val'             => '0',
		'stat_3_suffix'          => '',
		'stat_3_lbl'             => 'Additives or preservatives',
		'finale_eyebrow'         => 'The collection',
		'finale_title'           => 'Eight treasures.',
		'finale_title_em'        => 'One island.',
		'closing_title'          => 'Naturally,',
		'closing_title_em'       => 'Better.',
		'closing_lede'           => 'Bulk export, private label or retail distribution — our team in Sri Lanka will tailor packaging, volumes and certification documents to your market.',
		'closing_cta_text'       => 'Start an export enquiry',
		'closing_secondary_text' => 'Visit the classic website',
		'certs_csv'              => 'USDA Organic, EU Organic, BRCGS Food Safety, SGS ISO 22000, SGS HACCP, GMP & FDA Registered',
		'email'                  => pf_field( 'footer_email', $front_id, 'sales@planetsfinest.com' ),
		'phone'                  => pf_field( 'footer_phone_1', $front_id, '+94 112 465 735' ),
		'address'                => pf_field( 'footer_address', $front_id, 'Coconut Triangle Organic Estate, Kurunegala 60000, Sri Lanka' ),
	);
}

/**
 * Return the ACF Local Field Group schema for the Immersive 3D Showcase template.
 */
function pf_showcase_get_acf_group_definition() {
	$d        = pf_showcase_default_site_copy();
	$catalog  = function_exists( 'pf_get_default_products_catalog' ) ? pf_get_default_products_catalog() : array();
	$configs  = pf_showcase_scene_config();

	$fields = array(
		/* =====================================================================
		 * TAB 1: HERO & MANIFESTO
		 * ===================================================================== */
		array(
			'key'   => 'field_sc_tab_hero',
			'label' => '1. Hero & Manifesto',
			'name'  => '',
			'type'  => 'tab',
		),
		array(
			'key'           => 'field_sc_hero_eyebrow',
			'label'         => 'Hero Eyebrow Badge',
			'name'          => 'sc_hero_eyebrow',
			'type'          => 'text',
			'default_value' => $d['eyebrow'],
		),
		array(
			'key'           => 'field_sc_hero_title_a',
			'label'         => 'Hero Headline — Line 1',
			'name'          => 'sc_hero_title_a',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '50' ),
			'default_value' => $d['title_a'],
		),
		array(
			'key'           => 'field_sc_hero_title_b',
			'label'         => 'Hero Headline — Line 2 (Italic Gold)',
			'name'          => 'sc_hero_title_b',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '50' ),
			'default_value' => $d['title_b'],
		),
		array(
			'key'           => 'field_sc_hero_lede',
			'label'         => 'Hero Subtitle',
			'name'          => 'sc_hero_lede',
			'type'          => 'textarea',
			'rows'          => 2,
			'default_value' => $d['lede'],
		),
		array(
			'key'           => 'field_sc_hero_cta_text',
			'label'         => 'Hero Button Text',
			'name'          => 'sc_hero_cta_text',
			'type'          => 'text',
			'default_value' => $d['hero_cta_text'],
		),
		array(
			'key'           => 'field_sc_manifesto_eyebrow',
			'label'         => 'Manifesto Eyebrow',
			'name'          => 'sc_manifesto_eyebrow',
			'type'          => 'text',
			'default_value' => $d['manifesto_eyebrow'],
		),
		array(
			'key'           => 'field_sc_manifesto_text',
			'label'         => 'Manifesto Statement (Scroll-Lit Paragraph)',
			'name'          => 'sc_manifesto_text',
			'type'          => 'textarea',
			'rows'          => 3,
			'default_value' => $d['manifesto'],
		),
		array(
			'key'           => 'field_sc_stat_1_val',
			'label'         => 'Stat 1 Number',
			'name'          => 'sc_stat_1_val',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '16' ),
			'default_value' => $d['stat_1_val'],
		),
		array(
			'key'           => 'field_sc_stat_1_suffix',
			'label'         => 'Stat 1 Suffix',
			'name'          => 'sc_stat_1_suffix',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '16' ),
			'default_value' => $d['stat_1_suffix'],
		),
		array(
			'key'           => 'field_sc_stat_1_lbl',
			'label'         => 'Stat 1 Label',
			'name'          => 'sc_stat_1_lbl',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '68' ),
			'default_value' => $d['stat_1_lbl'],
		),
		array(
			'key'           => 'field_sc_stat_2_val',
			'label'         => 'Stat 2 Number',
			'name'          => 'sc_stat_2_val',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '16' ),
			'default_value' => $d['stat_2_val'],
		),
		array(
			'key'           => 'field_sc_stat_2_suffix',
			'label'         => 'Stat 2 Suffix',
			'name'          => 'sc_stat_2_suffix',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '16' ),
			'default_value' => $d['stat_2_suffix'],
		),
		array(
			'key'           => 'field_sc_stat_2_lbl',
			'label'         => 'Stat 2 Label',
			'name'          => 'sc_stat_2_lbl',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '68' ),
			'default_value' => $d['stat_2_lbl'],
		),
		array(
			'key'           => 'field_sc_stat_3_val',
			'label'         => 'Stat 3 Number',
			'name'          => 'sc_stat_3_val',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '16' ),
			'default_value' => $d['stat_3_val'],
		),
		array(
			'key'           => 'field_sc_stat_3_suffix',
			'label'         => 'Stat 3 Suffix',
			'name'          => 'sc_stat_3_suffix',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '16' ),
			'default_value' => $d['stat_3_suffix'],
		),
		array(
			'key'           => 'field_sc_stat_3_lbl',
			'label'         => 'Stat 3 Label',
			'name'          => 'sc_stat_3_lbl',
			'type'          => 'text',
			'wrapper'       => array( 'width' => '68' ),
			'default_value' => $d['stat_3_lbl'],
		),
	);

	/* =========================================================================
	 * TABS 2–9: PRODUCT SCENES 1–8
	 * ========================================================================= */
	$n = 0;
	foreach ( $catalog as $item ) {
		if ( empty( $configs[ $item['slug'] ] ) ) {
			continue;
		}
		++$n;
		$cfg = $configs[ $item['slug'] ];
		$p   = "sc_p{$n}_";
		$k   = "field_sc_p{$n}_";

		$fields = array_merge(
			$fields,
			array(
				array(
					'key'   => "{$k}tab",
					'label' => "Product {$n}: {$cfg['short']}",
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'           => "{$k}enabled",
					'label'         => 'Show This Product Scene',
					'name'          => "{$p}enabled",
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 1,
					'wrapper'       => array( 'width' => '30' ),
				),
				array(
					'key'           => "{$k}theme",
					'label'         => 'Scene Theme',
					'name'          => "{$p}theme",
					'type'          => 'select',
					'choices'       => array(
						'light' => 'Light Background',
						'dark'  => 'Dark Background',
					),
					'default_value' => $cfg['theme'],
					'wrapper'       => array( 'width' => '35' ),
				),
				array(
					'key'           => "{$k}side",
					'label'         => 'Details Panel Side (Desktop)',
					'name'          => "{$p}side",
					'type'          => 'select',
					'choices'       => array(
						'right' => 'Right Side',
						'left'  => 'Left Side',
					),
					'default_value' => $cfg['side'],
					'wrapper'       => array( 'width' => '35' ),
				),
				array(
					'key'           => "{$k}image",
					'label'         => 'Product Image',
					'name'          => "{$p}image",
					'type'          => 'image',
					'return_format' => 'url',
					'preview_size'  => 'medium',
				),
				array(
					'key'           => "{$k}title",
					'label'         => 'Product Title',
					'name'          => "{$p}title",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => $item['title'],
				),
				array(
					'key'           => "{$k}short",
					'label'         => 'Short Label (Ticker & Navigation)',
					'name'          => "{$p}short",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => $cfg['short'],
				),
				array(
					'key'           => "{$k}category",
					'label'         => 'Category Label',
					'name'          => "{$p}category",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '34' ),
					'default_value' => $item['category'],
				),
				array(
					'key'           => "{$k}badge",
					'label'         => 'Product Card Badge',
					'name'          => "{$p}badge",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '33' ),
					'default_value' => $item['badge'],
				),
				array(
					'key'           => "{$k}word",
					'label'         => 'Giant Background Word',
					'name'          => "{$p}word",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '33' ),
					'default_value' => $cfg['word'],
				),
				array(
					'key'           => "{$k}tagline",
					'label'         => 'Intro Italic Tagline',
					'name'          => "{$p}tagline",
					'type'          => 'text',
					'default_value' => $cfg['tagline'],
				),
				array(
					'key'           => "{$k}description",
					'label'         => 'Product Description',
					'name'          => "{$p}description",
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => $item['excerpt'],
				),
				array(
					'key'           => "{$k}stat_value",
					'label'         => 'Highlight Stat Number',
					'name'          => "{$p}stat_value",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '25' ),
					'default_value' => (string) $cfg['stat']['value'],
				),
				array(
					'key'           => "{$k}stat_suffix",
					'label'         => 'Stat Suffix',
					'name'          => "{$p}stat_suffix",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '25' ),
					'default_value' => $cfg['stat']['suffix'],
				),
				array(
					'key'           => "{$k}stat_label",
					'label'         => 'Stat Label',
					'name'          => "{$p}stat_label",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => $cfg['stat']['label'],
				),
				array(
					'key'           => "{$k}ingredients",
					'label'         => 'Spec — Ingredients',
					'name'          => "{$p}ingredients",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => $item['ingredients'],
				),
				array(
					'key'           => "{$k}weight",
					'label'         => 'Spec — Format / Net Weight',
					'name'          => "{$p}weight",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => $item['weight'],
				),
				array(
					'key'           => "{$k}packaging",
					'label'         => 'Spec — Packaging',
					'name'          => "{$p}packaging",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => $item['packaging'],
				),
				array(
					'key'           => "{$k}shelf_life",
					'label'         => 'Spec — Shelf Life',
					'name'          => "{$p}shelf_life",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => $item['shelf_life'],
				),
				array(
					'key'           => "{$k}feature_1",
					'label'         => 'Feature / Callout 1',
					'name'          => "{$p}feature_1",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '33' ),
					'default_value' => $cfg['features'][0] ?? '',
				),
				array(
					'key'           => "{$k}feature_2",
					'label'         => 'Feature / Callout 2',
					'name'          => "{$p}feature_2",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '33' ),
					'default_value' => $cfg['features'][1] ?? '',
				),
				array(
					'key'           => "{$k}feature_3",
					'label'         => 'Feature / Callout 3',
					'name'          => "{$p}feature_3",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '34' ),
					'default_value' => $cfg['features'][2] ?? '',
				),
				array(
					'key'           => "{$k}cta_text",
					'label'         => 'Primary Button Text',
					'name'          => "{$p}cta_text",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => 'Request export pricing',
				),
				array(
					'key'           => "{$k}details_url",
					'label'         => 'Product Details Button URL',
					'name'          => "{$p}details_url",
					'type'          => 'text',
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => home_url( '/product/' . $item['slug'] . '/' ),
				),
				array(
					'key'           => "{$k}bg_1",
					'label'         => 'Background Gradient Top',
					'name'          => "{$p}bg_1",
					'type'          => 'color_picker',
					'wrapper'       => array( 'width' => '25' ),
					'default_value' => $cfg['bg'][0],
				),
				array(
					'key'           => "{$k}bg_2",
					'label'         => 'Background Gradient Bottom',
					'name'          => "{$p}bg_2",
					'type'          => 'color_picker',
					'wrapper'       => array( 'width' => '25' ),
					'default_value' => $cfg['bg'][1],
				),
				array(
					'key'           => "{$k}accent",
					'label'         => 'Accent Color',
					'name'          => "{$p}accent",
					'type'          => 'color_picker',
					'wrapper'       => array( 'width' => '25' ),
					'default_value' => $cfg['accent'],
				),
				array(
					'key'           => "{$k}ink",
					'label'         => 'Text Color',
					'name'          => "{$p}ink",
					'type'          => 'color_picker',
					'wrapper'       => array( 'width' => '25' ),
					'default_value' => $cfg['ink'],
				),
			)
		);
	}

	/* =========================================================================
	 * TAB 10: FINALE, CLOSING & CONTACT
	 * ========================================================================= */
	$fields = array_merge(
		$fields,
		array(
			array(
				'key'   => 'field_sc_tab_finale',
				'label' => 'Finale & Contact',
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'           => 'field_sc_finale_eyebrow',
				'label'         => 'Collection Section Eyebrow',
				'name'          => 'sc_finale_eyebrow',
				'type'          => 'text',
				'default_value' => $d['finale_eyebrow'],
			),
			array(
				'key'           => 'field_sc_finale_title',
				'label'         => 'Collection Heading — Part 1',
				'name'          => 'sc_finale_title',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '50' ),
				'default_value' => $d['finale_title'],
			),
			array(
				'key'           => 'field_sc_finale_title_em',
				'label'         => 'Collection Heading — Part 2 (Italic)',
				'name'          => 'sc_finale_title_em',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '50' ),
				'default_value' => $d['finale_title_em'],
			),
			array(
				'key'           => 'field_sc_closing_title',
				'label'         => 'Closing Headline — Part 1',
				'name'          => 'sc_closing_title',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '50' ),
				'default_value' => $d['closing_title'],
			),
			array(
				'key'           => 'field_sc_closing_title_em',
				'label'         => 'Closing Headline — Part 2 (Italic Gold)',
				'name'          => 'sc_closing_title_em',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '50' ),
				'default_value' => $d['closing_title_em'],
			),
			array(
				'key'           => 'field_sc_closing_lede',
				'label'         => 'Closing Description',
				'name'          => 'sc_closing_lede',
				'type'          => 'textarea',
				'rows'          => 3,
				'default_value' => $d['closing_lede'],
			),
			array(
				'key'           => 'field_sc_closing_cta_text',
				'label'         => 'Closing Primary Button Text',
				'name'          => 'sc_closing_cta_text',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '50' ),
				'default_value' => $d['closing_cta_text'],
			),
			array(
				'key'           => 'field_sc_closing_secondary_text',
				'label'         => 'Closing Secondary Button Text',
				'name'          => 'sc_closing_secondary_text',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '50' ),
				'default_value' => $d['closing_secondary_text'],
			),
			array(
				'key'           => 'field_sc_certs',
				'label'         => 'Certifications Marquee (Comma-Separated)',
				'name'          => 'sc_certs',
				'type'          => 'text',
				'default_value' => $d['certs_csv'],
			),
			array(
				'key'           => 'field_sc_contact_email',
				'label'         => 'Contact / Enquiry Email',
				'name'          => 'sc_contact_email',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '33' ),
				'default_value' => $d['email'],
			),
			array(
				'key'           => 'field_sc_contact_phone',
				'label'         => 'Contact Phone',
				'name'          => 'sc_contact_phone',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '33' ),
				'default_value' => $d['phone'],
			),
			array(
				'key'           => 'field_sc_contact_address',
				'label'         => 'Company Address',
				'name'          => 'sc_contact_address',
				'type'          => 'text',
				'wrapper'       => array( 'width' => '34' ),
				'default_value' => $d['address'],
			),
		)
	);

	return array(
		'key'                   => 'group_planetsfinest_showcase',
		'title'                 => "Planet's Finest — 3D Immersive Showcase Content",
		'fields'                => $fields,
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => PF_SHOWCASE_TEMPLATE,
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
 * Register the Showcase ACF Local Field Group on acf/init.
 */
function pf_showcase_register_acf_group() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( pf_showcase_get_acf_group_definition() );
}
add_action( 'acf/init', 'pf_showcase_register_acf_group' );

/**
 * Find or import a theme image into the WordPress Media Library so ACF Image
 * fields display live thumbnails in WP Admin.
 *
 * @param string $filename Filename inside assets/images/.
 * @param int    $post_id  Parent page ID.
 * @return int Attachment ID, or 0 on failure.
 */
function pf_showcase_ensure_media_attachment( $filename, $post_id = 0 ) {
	$base_name = pathinfo( $filename, PATHINFO_FILENAME );

	// Reuse an existing attachment if already imported.
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => '_pf_showcase_source_file',
					'value'   => $filename,
					'compare' => '=',
				),
			),
		)
	);
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	// Also check by filename in _wp_attached_file so we don't duplicate WooCommerce product images.
	$by_file = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => '_wp_attached_file',
					'value'   => $filename,
					'compare' => 'LIKE',
				),
			),
		)
	);
	if ( ! empty( $by_file ) ) {
		update_post_meta( $by_file[0], '_pf_showcase_source_file', $filename );
		return (int) $by_file[0];
	}

	$src = PF_THEME_DIR . '/assets/images/' . ltrim( $filename, '/' );
	if ( ! file_exists( $src ) ) {
		return 0;
	}

	$upload = wp_upload_bits( basename( $src ), null, file_get_contents( $src ) );
	if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( basename( $upload['file'] ), null );
	$attach_id = wp_insert_attachment(
		array(
			'guid'           => $upload['url'],
			'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
			'post_title'     => ucwords( str_replace( '-', ' ', $base_name ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$post_id
	);

	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}

	if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}
	$meta = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
	if ( ! is_wp_error( $meta ) && is_array( $meta ) ) {
		wp_update_attachment_metadata( $attach_id, $meta );
	}
	update_post_meta( $attach_id, '_pf_showcase_source_file', $filename );

	return (int) $attach_id;
}

/**
 * Populate every Showcase ACF field on the given page with rich initial content.
 *
 * @param int  $page_id WordPress Page ID.
 * @param bool $force   Overwrite existing non-empty values when true.
 */
function pf_showcase_seed_acf_fields( $page_id, $force = false ) {
	$page_id = (int) $page_id;
	if ( ! $page_id ) {
		return;
	}

	$group    = pf_showcase_get_acf_group_definition();
	$catalog  = function_exists( 'pf_get_default_products_catalog' ) ? pf_get_default_products_catalog() : array();
	$configs  = pf_showcase_scene_config();
	$img_map  = array();

	$n = 0;
	foreach ( $catalog as $item ) {
		if ( empty( $configs[ $item['slug'] ] ) ) {
			continue;
		}
		++$n;
		$img_map[ "sc_p{$n}_image" ] = $item['image'];
	}

	foreach ( $group['fields'] as $field ) {
		if ( empty( $field['name'] ) || 'tab' === $field['type'] ) {
			continue;
		}
		$name = $field['name'];
		$key  = $field['key'];

		if ( ! $force ) {
			$current = get_post_meta( $page_id, $name, true );
			if ( '' !== $current && null !== $current && false !== $current ) {
				continue;
			}
		}

		$val = $field['default_value'] ?? '';
		if ( 'image' === $field['type'] && ! empty( $img_map[ $name ] ) ) {
			$att_id = pf_showcase_ensure_media_attachment( $img_map[ $name ], $page_id );
			$val    = $att_id ? $att_id : pf_asset_img( $img_map[ $name ] );
		}

		if ( function_exists( 'update_field' ) ) {
			update_field( $key, $val, $page_id );
		} else {
			update_post_meta( $page_id, $name, $val );
			update_post_meta( $page_id, '_' . $name, $key );
		}
	}
}
