<?php
/**
 * Immersive Showcase — data layer.
 *
 * Every product scene is fully data-driven: copy, palette, imagery and the
 * named animation "recipes" (enter / object / motion / exit / particles) that
 * assets/showcase/js/showcase.js composes into a scroll-scrubbed timeline.
 *
 * Product base data (title, image, specs) is reused from the existing
 * pf_get_default_products_catalog() so both templates share one source.
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Scene configuration keyed by product slug.
 *
 * Animation recipe keys (see showcase.js `RECIPES`):
 *  enter     — how the whole scene is revealed over the previous one
 *              iris | irisLeft | rise | split | shutter | curtainLeft | curtainRight | diagonal
 *  object    — product entrance:  zoomDepth | immersive | drop | unfold | slideTilt | spinIn | tumble | riseBlur
 *  motion    — interaction phase: orbit | push | pan | float | pour
 *  exit      — product exit:      zoomThrough | spinOut | flyUp | sink | shrink
 *  particles — canvas FX mode:    drops | bubbles | splash | sprinkles | embers | leaves | crystals | dust
 *  side      — where the details copy sits on desktop: left | right
 */
function pf_showcase_scene_config() {
	return array(
		'organic-virgin-coconut-oil'        => array(
			'short'     => 'Virgin Coconut Oil',
			'word'      => 'PURE',
			'tagline'   => 'Pressed cold. Within hours of harvest.',
			'theme'     => 'light',
			'bg'        => array( '#f3eee7', '#d8cdbf' ),
			'accent'    => '#7fae2e',
			'ink'       => '#1c2a17',
			'glow'      => 'rgba(245, 214, 140, .65)',
			'focus'     => '50% 62%',
			'crops'     => array( '28% 72%', '74% 72%', '86% 38%' ),
			'stat'      => array( 'value' => 100, 'suffix' => '%', 'label' => 'Cold-pressed fresh kernel' ),
			'features'  => array( 'Rich in lauric acid & MCTs', 'Unrefined, unbleached, undeodorised', 'Natural tropical aroma' ),
			'enter'     => 'iris',
			'object'    => 'zoomDepth',
			'motion'    => 'orbit',
			'exit'      => 'zoomThrough',
			'particles' => 'drops',
			'side'      => 'right',
		),
		'organic-king-coconut-water'        => array(
			'short'     => 'King Coconut Water',
			'word'      => 'THAMBILI',
			'tagline'   => 'The island\'s own electrolyte.',
			'theme'     => 'dark',
			'bg'        => array( '#0c1d10', '#24401c' ),
			'accent'    => '#f59a2c',
			'ink'       => '#fff4e6',
			'glow'      => 'rgba(245, 154, 44, .45)',
			'focus'     => '50% 52%',
			'crops'     => array( '88% 40%', '12% 62%', '88% 86%' ),
			'stat'      => array( 'value' => 0, 'suffix' => 'g', 'label' => 'Added sugar. Ever.' ),
			'features'  => array( 'Natural electrolytes & potassium', 'Hand-harvested at peak maturity', 'Bottled fresh at source' ),
			'enter'     => 'rise',
			'object'    => 'immersive',
			'motion'    => 'push',
			'exit'      => 'spinOut',
			'particles' => 'bubbles',
			'side'      => 'left',
		),
		'organic-coconut-milk'              => array(
			'short'     => 'Coconut Milk',
			'word'      => 'SILK',
			'tagline'   => 'First press. Nothing added.',
			'theme'     => 'light',
			'bg'        => array( '#f4f8fa', '#d6e6ec' ),
			'accent'    => '#2e7d32',
			'ink'       => '#0f2a1b',
			'glow'      => 'rgba(255, 255, 255, .9)',
			'focus'     => '50% 58%',
			'crops'     => array( '22% 74%', '80% 74%', '90% 56%' ),
			'stat'      => array( 'value' => 0, 'suffix' => '', 'label' => 'Gums, stabilisers or thickeners' ),
			'features'  => array( 'Velvety first-press extract', 'No guar gum or stabilisers', 'Curries, smoothies & soups' ),
			'enter'     => 'split',
			'object'    => 'drop',
			'motion'    => 'pan',
			'exit'      => 'flyUp',
			'particles' => 'splash',
			'side'      => 'right',
		),
		'organic-coconut-whipping-cream'    => array(
			'short'     => 'Whipping Cream',
			'word'      => 'CLOUD',
			'tagline'   => 'Whips to peaks in minutes.',
			'theme'     => 'light',
			'bg'        => array( '#f5f2f9', '#ddd5ec' ),
			'accent'    => '#6a5aa8',
			'ink'       => '#231c3b',
			'glow'      => 'rgba(206, 190, 245, .7)',
			'focus'     => '42% 55%',
			'crops'     => array( '74% 60%', '16% 60%', '86% 44%' ),
			'stat'      => array( 'value' => 3, 'suffix' => ' min', 'label' => 'To luscious dairy-free peaks' ),
			'features'  => array( 'High-fat organic coconut cream', 'No sweeteners or colours', 'Vegan desserts & specialty coffee' ),
			'enter'     => 'curtainRight',
			'object'    => 'unfold',
			'motion'    => 'float',
			'exit'      => 'sink',
			'particles' => 'sprinkles',
			'side'      => 'left',
		),
		'organic-young-jackfruit-bbq-sauce' => array(
			'short'     => 'Jackfruit in BBQ Sauce',
			'word'      => 'SMOKE',
			'tagline'   => 'Campfire flavour. Plant-based.',
			'theme'     => 'dark',
			'bg'        => array( '#130a06', '#3a1a0c' ),
			'accent'    => '#ff7a2f',
			'ink'       => '#fbe9dc',
			'glow'      => 'rgba(255, 122, 47, .45)',
			'focus'     => '31% 74%',
			'crops'     => array( '68% 66%', '72% 88%', '10% 72%' ),
			'stat'      => array( 'value' => 400, 'suffix' => 'g', 'label' => 'Heat, pull & serve' ),
			'features'  => array( 'Tender pulled young jackfruit', 'Rich organic smokey BBQ sauce', 'Burgers, sliders, tacos & wraps' ),
			'enter'     => 'shutter',
			'object'    => 'slideTilt',
			'motion'    => 'orbit',
			'exit'      => 'zoomThrough',
			'particles' => 'embers',
			'side'      => 'right',
		),
		'organic-young-jackfruit-brine'     => array(
			'short'     => 'Jackfruit in Brine',
			'word'      => 'FRESH',
			'tagline'   => 'Harvested young. Endlessly versatile.',
			'theme'     => 'dark',
			'bg'        => array( '#08170c', '#1d3b1b' ),
			'accent'    => '#b9d940',
			'ink'       => '#eef6e0',
			'glow'      => 'rgba(185, 217, 64, .38)',
			'focus'     => '50% 52%',
			'crops'     => array( '14% 70%', '86% 74%', '50% 20%' ),
			'stat'      => array( 'value' => 3, 'suffix' => 'kg', 'label' => 'Foodservice tins available' ),
			'features'  => array( 'Neutral flavour, meaty texture', 'Absorbs marinades effortlessly', 'Sea salt & organic lime only' ),
			'enter'     => 'irisLeft',
			'object'    => 'spinIn',
			'motion'    => 'pan',
			'exit'      => 'flyUp',
			'particles' => 'leaves',
			'side'      => 'left',
		),
		'organic-coconut-sugar'             => array(
			'short'     => 'Coconut Sugar',
			'word'      => 'GOLDEN',
			'tagline'   => 'Blossom nectar, slow-crystallised.',
			'theme'     => 'light',
			'bg'        => array( '#f7eed0', '#e7cd86' ),
			'accent'    => '#1f4a2a',
			'ink'       => '#2b2110',
			'glow'      => 'rgba(255, 220, 130, .75)',
			'focus'     => '50% 50%',
			'crops'     => array( '14% 74%', '86% 60%', '78% 90%' ),
			'stat'      => array( 'value' => 35, 'suffix' => '', 'label' => 'Low glycaemic index (approx.)' ),
			'features'  => array( 'Hand-tapped blossom nectar', 'Rich caramel notes', 'Unrefined golden crystals' ),
			'enter'     => 'diagonal',
			'object'    => 'tumble',
			'motion'    => 'pour',
			'exit'      => 'shrink',
			'particles' => 'crystals',
			'side'      => 'right',
		),
		'organic-coconut-flour'             => array(
			'short'     => 'Coconut Flour',
			'word'      => 'FIBRE',
			'tagline'   => 'Stone-milled. Naturally gluten-free.',
			'theme'     => 'light',
			'bg'        => array( '#f1ede4', '#d9d0bd' ),
			'accent'    => '#7cb342',
			'ink'       => '#26261c',
			'glow'      => 'rgba(255, 252, 240, .9)',
			'focus'     => '52% 66%',
			'crops'     => array( '18% 72%', '84% 80%', '92% 72%' ),
			'stat'      => array( 'value' => 0, 'suffix' => '', 'label' => 'Grains. Keto-friendly & high fibre' ),
			'features'  => array( 'High fibre, grain-free', 'Naturally sweet aroma', 'Ideal for gluten-free baking' ),
			'enter'     => 'curtainLeft',
			'object'    => 'riseBlur',
			'motion'    => 'float',
			'exit'      => 'zoomThrough',
			'particles' => 'dust',
			'side'      => 'left',
		),
	);
}

/**
 * Safely read a Showcase ACF field while preserving "0" and false values.
 *
 * @param string $name    ACF field name.
 * @param int    $page_id Page ID.
 * @param mixed  $default Default fallback when field is unset or empty string.
 * @return mixed
 */
function pf_sc_field( $name, $page_id = 0, $default = '' ) {
	if ( ! $page_id ) {
		$page_id = get_queried_object_id();
	}

	$val = null;
	if ( $page_id && function_exists( 'get_field' ) ) {
		$val = get_field( $name, $page_id );
	}
	if ( ( null === $val || '' === $val || false === $val ) && $page_id ) {
		$meta = get_post_meta( $page_id, $name, true );
		if ( '' !== $meta && null !== $meta && false !== $meta ) {
			$val = $meta;
		}
	}

	if ( null === $val || '' === $val ) {
		return $default;
	}
	return $val;
}

/**
 * Merge catalog + scene config + page ACF fields into the render-ready product list.
 *
 * @param int $page_id WordPress Page ID.
 * @return array[]
 */
function pf_showcase_get_products( $page_id = 0 ) {
	if ( ! $page_id ) {
		$page_id = get_queried_object_id();
	}
	$catalog  = function_exists( 'pf_get_default_products_catalog' ) ? pf_get_default_products_catalog() : array();
	$configs  = pf_showcase_scene_config();
	$products = array();

	$n = 0;
	foreach ( $catalog as $item ) {
		if ( empty( $configs[ $item['slug'] ] ) ) {
			continue;
		}
		++$n;
		$cfg = $configs[ $item['slug'] ];
		$p   = "sc_p{$n}_";

		// Allow hiding a product scene via its ACF toggle.
		$enabled_raw = $page_id ? get_post_meta( $page_id, "{$p}enabled", true ) : '';
		if ( '' !== $enabled_raw && ! (int) $enabled_raw ) {
			continue;
		}

		$title       = pf_sc_field( "{$p}title", $page_id, $item['title'] );
		$short       = pf_sc_field( "{$p}short", $page_id, $cfg['short'] );
		$category    = pf_sc_field( "{$p}category", $page_id, $item['category'] );
		$badge       = pf_sc_field( "{$p}badge", $page_id, $item['badge'] );
		$word        = pf_sc_field( "{$p}word", $page_id, $cfg['word'] );
		$tagline     = pf_sc_field( "{$p}tagline", $page_id, $cfg['tagline'] );
		$excerpt     = pf_sc_field( "{$p}description", $page_id, $item['excerpt'] );
		$image_url   = pf_image_field( "{$p}image", $page_id, $item['image'] );
		$stat_val    = pf_sc_field( "{$p}stat_value", $page_id, (string) $cfg['stat']['value'] );
		$stat_suffix = pf_sc_field( "{$p}stat_suffix", $page_id, $cfg['stat']['suffix'] );
		$stat_label  = pf_sc_field( "{$p}stat_label", $page_id, $cfg['stat']['label'] );
		$ingredients = pf_sc_field( "{$p}ingredients", $page_id, $item['ingredients'] );
		$weight      = pf_sc_field( "{$p}weight", $page_id, $item['weight'] );
		$packaging   = pf_sc_field( "{$p}packaging", $page_id, $item['packaging'] );
		$shelf_life  = pf_sc_field( "{$p}shelf_life", $page_id, $item['shelf_life'] );
		$cta_text    = pf_sc_field( "{$p}cta_text", $page_id, 'Request export pricing' );
		$details_url = pf_sc_field( "{$p}details_url", $page_id, home_url( '/product/' . $item['slug'] . '/' ) );
		$theme       = pf_sc_field( "{$p}theme", $page_id, $cfg['theme'] );
		$side        = pf_sc_field( "{$p}side", $page_id, $cfg['side'] );
		$bg1         = pf_sc_field( "{$p}bg_1", $page_id, $cfg['bg'][0] );
		$bg2         = pf_sc_field( "{$p}bg_2", $page_id, $cfg['bg'][1] );
		$accent      = pf_sc_field( "{$p}accent", $page_id, $cfg['accent'] );
		$ink         = pf_sc_field( "{$p}ink", $page_id, $cfg['ink'] );

		$features = array_values(
			array_filter(
				array(
					pf_sc_field( "{$p}feature_1", $page_id, $cfg['features'][0] ?? '' ),
					pf_sc_field( "{$p}feature_2", $page_id, $cfg['features'][1] ?? '' ),
					pf_sc_field( "{$p}feature_3", $page_id, $cfg['features'][2] ?? '' ),
				),
				static function ( $v ) {
					return '' !== trim( (string) $v );
				}
			)
		);

		$products[] = array_merge(
			$item,
			$cfg,
			array(
				'title'     => $title,
				'short'     => $short,
				'category'  => $category,
				'badge'     => $badge,
				'word'      => $word,
				'tagline'   => $tagline,
				'excerpt'   => $excerpt,
				'image_url' => $image_url,
				'url'       => $details_url,
				'cta_text'  => $cta_text,
				'theme'     => $theme,
				'side'      => $side,
				'bg'        => array( $bg1, $bg2 ),
				'accent'    => $accent,
				'ink'       => $ink,
				'stat'      => array(
					'value'  => $stat_val,
					'suffix' => $stat_suffix,
					'label'  => $stat_label,
				),
				'features'  => $features,
				'specs'     => array(
					array( 'label' => 'Ingredients', 'value' => $ingredients ),
					array( 'label' => 'Format', 'value' => $weight ),
					array( 'label' => 'Packaging', 'value' => $packaging ),
					array( 'label' => 'Shelf life', 'value' => $shelf_life ),
				),
				// Animation recipe handed to JS as JSON (kept separate from copy).
				'recipe'    => array(
					'enter'     => $cfg['enter'],
					'object'    => $cfg['object'],
					'motion'    => $cfg['motion'],
					'exit'      => $cfg['exit'],
					'particles' => $cfg['particles'],
					'side'      => $side,
					'theme'     => $theme,
					'accent'    => $accent,
					'ink'       => $ink,
				),
			)
		);
	}

	/**
	 * Filter the showcase product list (add, remove or reorder scenes).
	 *
	 * @param array[] $products Render-ready products.
	 */
	return apply_filters( 'pf_showcase_products', $products );
}

/**
 * Brand-level copy for hero, manifesto, finale and closing (ACF-driven).
 *
 * @param int $page_id WordPress Page ID.
 */
function pf_showcase_site_copy( $page_id = 0 ) {
	if ( ! $page_id ) {
		$page_id = get_queried_object_id();
	}
	$d = function_exists( 'pf_showcase_default_site_copy' ) ? pf_showcase_default_site_copy() : array();

	$certs_csv = pf_sc_field( 'sc_certs', $page_id, $d['certs_csv'] ?? '' );
	$certs     = array_values(
		array_filter(
			array_map( 'trim', explode( ',', (string) $certs_csv ) )
		)
	);

	return array(
		'eyebrow'                => pf_sc_field( 'sc_hero_eyebrow', $page_id, $d['eyebrow'] ?? '' ),
		'title_a'                => pf_sc_field( 'sc_hero_title_a', $page_id, $d['title_a'] ?? '' ),
		'title_b'                => pf_sc_field( 'sc_hero_title_b', $page_id, $d['title_b'] ?? '' ),
		'lede'                   => pf_sc_field( 'sc_hero_lede', $page_id, $d['lede'] ?? '' ),
		'hero_cta_text'          => pf_sc_field( 'sc_hero_cta_text', $page_id, $d['hero_cta_text'] ?? 'Begin the journey' ),
		'manifesto_eyebrow'      => pf_sc_field( 'sc_manifesto_eyebrow', $page_id, $d['manifesto_eyebrow'] ?? 'Our promise' ),
		'manifesto'              => pf_sc_field( 'sc_manifesto_text', $page_id, $d['manifesto'] ?? '' ),
		'manifesto_stats'        => array(
			array(
				'value'  => pf_sc_field( 'sc_stat_1_val', $page_id, $d['stat_1_val'] ?? '8' ),
				'suffix' => pf_sc_field( 'sc_stat_1_suffix', $page_id, $d['stat_1_suffix'] ?? '' ),
				'label'  => pf_sc_field( 'sc_stat_1_lbl', $page_id, $d['stat_1_lbl'] ?? 'Signature superfoods' ),
			),
			array(
				'value'  => pf_sc_field( 'sc_stat_2_val', $page_id, $d['stat_2_val'] ?? '100' ),
				'suffix' => pf_sc_field( 'sc_stat_2_suffix', $page_id, $d['stat_2_suffix'] ?? '%' ),
				'label'  => pf_sc_field( 'sc_stat_2_lbl', $page_id, $d['stat_2_lbl'] ?? 'Certified organic' ),
			),
			array(
				'value'  => pf_sc_field( 'sc_stat_3_val', $page_id, $d['stat_3_val'] ?? '0' ),
				'suffix' => pf_sc_field( 'sc_stat_3_suffix', $page_id, $d['stat_3_suffix'] ?? '' ),
				'label'  => pf_sc_field( 'sc_stat_3_lbl', $page_id, $d['stat_3_lbl'] ?? 'Additives or preservatives' ),
			),
		),
		'finale_eyebrow'         => pf_sc_field( 'sc_finale_eyebrow', $page_id, $d['finale_eyebrow'] ?? 'The collection' ),
		'finale_title'           => pf_sc_field( 'sc_finale_title', $page_id, $d['finale_title'] ?? 'Eight treasures.' ),
		'finale_title_em'        => pf_sc_field( 'sc_finale_title_em', $page_id, $d['finale_title_em'] ?? 'One island.' ),
		'closing_title'          => pf_sc_field( 'sc_closing_title', $page_id, $d['closing_title'] ?? 'Naturally,' ),
		'closing_title_em'       => pf_sc_field( 'sc_closing_title_em', $page_id, $d['closing_title_em'] ?? 'Better.' ),
		'closing_lede'           => pf_sc_field( 'sc_closing_lede', $page_id, $d['closing_lede'] ?? '' ),
		'closing_cta_text'       => pf_sc_field( 'sc_closing_cta_text', $page_id, $d['closing_cta_text'] ?? 'Start an export enquiry' ),
		'closing_secondary_text' => pf_sc_field( 'sc_closing_secondary_text', $page_id, $d['closing_secondary_text'] ?? 'Visit the classic website' ),
		'email'                  => pf_sc_field( 'sc_contact_email', $page_id, $d['email'] ?? 'sales@planetsfinest.com' ),
		'phone'                  => pf_sc_field( 'sc_contact_phone', $page_id, $d['phone'] ?? '+94 112 465 735' ),
		'address'                => pf_sc_field( 'sc_contact_address', $page_id, $d['address'] ?? '' ),
		'certs'                  => $certs,
	);
}
