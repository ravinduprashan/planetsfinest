<?php
/**
 * Showcase hero: 3D product ring + headline.
 *
 * @var array $products
 * @var array $copy
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$count = max( 1, count( $products ) );
?>
<section class="xp-hero" id="xp-hero" aria-labelledby="xp-hero-title">
	<div class="xp-hero-bg" aria-hidden="true">
		<span class="xp-mesh xp-mesh-1"></span>
		<span class="xp-mesh xp-mesh-2"></span>
		<span class="xp-mesh xp-mesh-3"></span>
		<span class="xp-hero-horizon"></span>
	</div>

	<div class="xp-hero-ring-wrap" aria-hidden="true">
		<div class="xp-hero-ring" style="--n: <?php echo esc_attr( $count ); ?>">
			<?php foreach ( $products as $i => $p ) : ?>
				<div class="xp-ring-card" style="--i: <?php echo esc_attr( $i ); ?>; --accent: <?php echo esc_attr( $p['accent'] ); ?>">
					<img src="<?php echo esc_url( $p['image_url'] ); ?>" alt="" style="object-position: <?php echo esc_attr( $p['focus'] ); ?>" decoding="async" <?php echo $i > 2 ? 'loading="lazy"' : ''; ?>>
					<span class="xp-ring-label"><?php echo esc_html( $p['short'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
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
