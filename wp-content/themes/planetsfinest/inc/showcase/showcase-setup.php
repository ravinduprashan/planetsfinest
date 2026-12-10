<?php
/**
 * Immersive Showcase — bootstrap.
 *
 * Fully isolated from the classic home template:
 *  - assets are only enqueued on pages using template-showcase.php
 *  - the classic theme CSS/JS (and WooCommerce/block CSS) are dequeued there
 *  - a dedicated "/experience/" page is created once if it does not exist
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PF_SHOWCASE_VERSION', '1.0.0' );
define( 'PF_SHOWCASE_TEMPLATE', 'template-showcase.php' );

require_once __DIR__ . '/showcase-data.php';
require_once __DIR__ . '/showcase-acf.php';

/**
 * Is the current request rendering the showcase template?
 */
function pf_is_showcase() {
	return is_page_template( PF_SHOWCASE_TEMPLATE );
}

/**
 * Enqueue showcase assets & strip unrelated ones (runs after the theme's own enqueue).
 */
function pf_showcase_enqueue_assets() {
	if ( ! pf_is_showcase() ) {
		return;
	}

	// Isolation: the classic template's styles/scripts are not needed here.
	foreach ( array( 'pf-main-style', 'pf-google-fonts', 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
	wp_dequeue_script( 'pf-main-js' );

	$base = PF_THEME_URI . '/assets/showcase';
	$dir  = PF_THEME_DIR . '/assets/showcase';
	$ver  = static function ( $file ) use ( $dir ) {
		$path = $dir . $file;
		return file_exists( $path ) ? PF_SHOWCASE_VERSION . '.' . filemtime( $path ) : PF_SHOWCASE_VERSION;
	};

	wp_enqueue_style(
		'pf-showcase-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..800;1,9..144,300..700&family=Manrope:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'pf-showcase', $base . '/css/showcase.css', array( 'pf-showcase-fonts' ), $ver( '/css/showcase.css' ) );

	wp_enqueue_script( 'pf-gsap', $base . '/vendor/gsap.min.js', array(), '3.15.1', true );
	wp_enqueue_script( 'pf-gsap-st', $base . '/vendor/ScrollTrigger.min.js', array( 'pf-gsap' ), '3.15.1', true );
	wp_enqueue_script( 'pf-lenis', $base . '/vendor/lenis.min.js', array(), '1.3.30', true );
	wp_enqueue_script( 'pf-showcase-fx', $base . '/js/particles.js', array(), $ver( '/js/particles.js' ), true );
	wp_enqueue_script( 'pf-showcase', $base . '/js/showcase.js', array( 'pf-gsap', 'pf-gsap-st', 'pf-lenis', 'pf-showcase-fx' ), $ver( '/js/showcase.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'pf_showcase_enqueue_assets', 100 );

/**
 * No WooCommerce frontend CSS on the showcase.
 */
add_filter(
	'woocommerce_enqueue_styles',
	static function ( $styles ) {
		return pf_is_showcase() ? array() : $styles;
	}
);

/**
 * Preload the first scene image + fonts host for a faster first paint.
 */
function pf_showcase_resource_hints() {
	if ( ! pf_is_showcase() ) {
		return;
	}
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	$products = pf_showcase_get_products();
	if ( ! empty( $products[0]['image_url'] ) ) {
		echo '<link rel="preload" as="image" href="' . esc_url( $products[0]['image_url'] ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'pf_showcase_resource_hints', 1 );

/**
 * Body class hook for the showcase.
 */
add_filter(
	'body_class',
	static function ( $classes ) {
		if ( pf_is_showcase() ) {
			$classes[] = 'pf-showcase';
		}
		return $classes;
	}
);

/**
 * Create the dedicated "Experience" page once, wired to the showcase template.
 * Never touches the existing front page or its template.
 */
function pf_showcase_ensure_page() {
	$page_id = (int) get_option( 'pf_showcase_page_id' );

	if ( ! $page_id || ! get_post( $page_id ) ) {
		$existing = get_page_by_path( 'experience' );
		if ( $existing ) {
			$page_id = (int) $existing->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => 'Experience',
					'post_name'    => 'experience',
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
		}
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', PF_SHOWCASE_TEMPLATE );
			update_option( 'pf_showcase_page_id', (int) $page_id );
		}
	}

	if ( $page_id && ! is_wp_error( $page_id ) && ! get_option( 'pf_showcase_acf_seeded' ) ) {
		pf_showcase_seed_acf_fields( $page_id, false );
		update_option( 'pf_showcase_acf_seeded', 1 );
	}
}
add_action( 'init', 'pf_showcase_ensure_page', 30 );

/**
 * Small template-part loader that passes data in without globals.
 *
 * @param string $part Part name inside template-parts/showcase/.
 * @param array  $args Variables for the part.
 */
function pf_showcase_part( $part, $args = array() ) {
	$file = PF_THEME_DIR . '/template-parts/showcase/' . $part . '.php';
	if ( file_exists( $file ) ) {
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
		extract( $args, EXTR_SKIP );
		include $file;
	}
}
