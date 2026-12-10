<?php
/**
 * Showcase hero: 3D spatial depth product constellation + headline.
 *
 * Uses the same ACF-configured products & Media Library images from
 * Pages -> Experience -> Product 1..8.
 *
 * @var array $products
 * @var array $copy
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Radial depth slots (flanking the center headline: left/right, depth, fly-out vector)
$slots = array(
	array( 'dx' => -1.15, 'dy' => -0.65, 'depth' => 1.15, 'rot' => -6 ),
	array( 'dx' => -0.75, 'dy' => -0.05, 'depth' => 0.68, 'rot' => 5 ),
	array( 'dx' => -1.25, 'dy' => 0.72,  'depth' => 1.25, 'rot' => 4 ),
	array( 'dx' => -0.60, 'dy' => 0.95,  'depth' => 0.80, 'rot' => -5 ),
	array( 'dx' => 1.18,  'dy' => -0.68, 'depth' => 1.18, 'rot' => 6 ),
	array( 'dx' => 0.72,  'dy' => -0.08, 'depth' => 0.65, 'rot' => -5 ),
	array( 'dx' => 1.28,  'dy' => 0.74,  'depth' => 1.28, 'rot' => -4 ),
	array( 'dx' => 0.58,  'dy' => 0.95,  'depth' => 0.78, 'rot' => 5 ),
);
?>
<section class="xp-hero" id="xp-hero" aria-labelledby="xp-hero-title">
	<div class="xp-hero-bg" aria-hidden="true">
		<span class="xp-mesh xp-mesh-1"></span>
		<span class="xp-mesh xp-mesh-2"></span>
		<span class="xp-mesh xp-mesh-3"></span>
		<span class="xp-hero-horizon"></span>
	</div>

	<div class="xp-constellation" aria-hidden="true">
		<?php foreach ( $products as $i => $p ) :
			$slot = $slots[ $i % count( $slots ) ];
			?>
			<div
				class="xp-float-card xp-float-card--<?php echo esc_attr( $i + 1 ); ?>"
				data-dx="<?php echo esc_attr( $slot['dx'] ); ?>"
				data-dy="<?php echo esc_attr( $slot['dy'] ); ?>"
				data-depth="<?php echo esc_attr( $slot['depth'] ); ?>"
				data-rot="<?php echo esc_attr( $slot['rot'] ); ?>"
				style="--accent: <?php echo esc_attr( $p['accent'] ); ?>; --bob-delay: <?php echo esc_attr( ( $i * -0.9 ) . 's' ); ?>;">
				<div class="xp-float-card-inner">
					<img src="<?php echo esc_url( $p['image_url'] ); ?>" alt="" style="object-position: <?php echo esc_attr( $p['focus'] ); ?>" decoding="async" <?php echo $i > 3 ? 'loading="lazy"' : ''; ?>>
					<span class="xp-float-label"><?php echo esc_html( $p['short'] ); ?></span>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="xp-hero-copy">
		<p class="xp-hero-eyebrow"><span class="xp-pulse"></span><?php echo esc_html( $copy['eyebrow'] ); ?></p>
		<h1 class="xp-hero-title" id="xp-hero-title">
			<span class="xp-hero-line" data-split><?php echo esc_html( $copy['title_a'] ); ?></span>
			<span class="xp-hero-line xp-hero-line--italic" data-split><?php echo esc_html( $copy['title_b'] ); ?></span>
		</h1>
		<p class="xp-hero-lede"><?php echo esc_html( $copy['lede'] ); ?></p>
		<a class="xp-btn xp-btn--light" href="#xp-theater" data-jump="0">
			<span><?php echo esc_html( $copy['hero_cta_text'] ); ?></span>
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
		</a>
	</div>

	<div class="xp-scroll-cue" aria-hidden="true"><span>Scroll</span><i></i></div>
</section>
