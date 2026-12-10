<?php
/**
 * Showcase finale: 3D-assembling collection grid + closing statement.
 *
 * @var array $products
 * @var array $copy
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="xp-finale" id="xp-collection" aria-labelledby="xp-finale-title">
	<div class="xp-finale-head">
		<p class="xp-eyebrow"><span>∞</span><?php echo esc_html( $copy['finale_eyebrow'] ); ?></p>
		<h2 class="xp-finale-title" id="xp-finale-title"><?php echo esc_html( $copy['finale_title'] ); ?> <em><?php echo esc_html( $copy['finale_title_em'] ); ?></em></h2>
	</div>
	<div class="xp-finale-grid">
		<?php foreach ( $products as $i => $p ) : ?>
			<a class="xp-tile" href="#xp-<?php echo esc_attr( $p['slug'] ); ?>" data-jump="<?php echo esc_attr( $i ); ?>" style="--accent: <?php echo esc_attr( $p['accent'] ); ?>; --bg1: <?php echo esc_attr( $p['bg'][0] ); ?>; --bg2: <?php echo esc_attr( $p['bg'][1] ); ?>">
				<span class="xp-tile-img"><img src="<?php echo esc_url( $p['image_url'] ); ?>" alt="" loading="lazy" decoding="async" style="object-position: <?php echo esc_attr( $p['focus'] ); ?>"></span>
				<span class="xp-tile-meta">
					<span class="xp-tile-cat"><?php echo esc_html( $p['category'] ); ?></span>
					<span class="xp-tile-name"><?php echo esc_html( $p['title'] ); ?></span>
				</span>
				<span class="xp-tile-arrow" aria-hidden="true">↗</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="xp-closing" aria-labelledby="xp-closing-title">
	<div class="xp-marquee" aria-label="Certifications">
		<div class="xp-marquee-track">
			<?php for ( $r = 0; $r < 2; $r++ ) : ?>
				<?php foreach ( $copy['certs'] as $cert ) : ?>
					<span <?php echo $r ? 'aria-hidden="true"' : ''; ?>><?php echo esc_html( $cert ); ?></span>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
	<div class="xp-closing-inner">
		<h2 class="xp-closing-title" id="xp-closing-title" data-split-words><?php echo esc_html( $copy['closing_title'] ); ?> <em><?php echo esc_html( $copy['closing_title_em'] ); ?></em></h2>
		<p class="xp-closing-lede"><?php echo esc_html( $copy['closing_lede'] ); ?></p>
		<div class="xp-actions xp-actions--center">
			<a class="xp-btn xp-btn--light" href="mailto:<?php echo esc_attr( $copy['email'] ); ?>?subject=<?php echo rawurlencode( "Planet's Finest export enquiry" ); ?>"><span><?php echo esc_html( $copy['closing_cta_text'] ); ?></span></a>
			<a class="xp-btn xp-btn--outline-light" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php echo esc_html( $copy['closing_secondary_text'] ); ?></span></a>
		</div>
	</div>
</section>
