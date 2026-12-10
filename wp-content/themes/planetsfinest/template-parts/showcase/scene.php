<?php
/**
 * Reusable product scene (one per product).
 *
 * Layers (back → front):
 *   bg (gradient, ambient photo, glow, floor) → giant word → bleed (immersive only)
 *   → floating photo crops → 3D stage (shadow + slab object) → intro / callouts
 *   → details panel (copy, stat, specs, chips, actions)
 *
 * The animation recipe is passed as JSON in data-recipe and composed by showcase.js.
 *
 * @var array $product
 * @var int   $index
 * @var int   $total
 * @var array $copy
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p        = $product;
$num      = str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT );
$of       = str_pad( (string) $total, 2, '0', STR_PAD_LEFT );
$title_id = 'xp-title-' . $p['slug'];
$img      = $p['image_url'];
$eager    = 0 === $index;
$style    = sprintf(
	'--bg1:%1$s;--bg2:%2$s;--accent:%3$s;--ink:%4$s;--glow:%5$s;--focus:%6$s;',
	$p['bg'][0],
	$p['bg'][1],
	$p['accent'],
	$p['ink'],
	$p['glow'],
	$p['focus']
);
$mail = 'mailto:' . $copy['email'] . '?subject=' . rawurlencode( 'Export enquiry — ' . $p['title'] );
?>
<article
	class="xp-scene xp-theme-<?php echo esc_attr( $p['theme'] ); ?> xp-side-<?php echo esc_attr( $p['side'] ); ?>"
	id="xp-<?php echo esc_attr( $p['slug'] ); ?>"
	data-index="<?php echo esc_attr( $index ); ?>"
	data-recipe="<?php echo esc_attr( wp_json_encode( $p['recipe'] ) ); ?>"
	data-stat="<?php echo esc_attr( $p['stat']['value'] ); ?>"
	style="<?php echo esc_attr( $style ); ?>"
	aria-labelledby="<?php echo esc_attr( $title_id ); ?>">

	<div class="xp-scene-visual">
		<div class="xp-bg" aria-hidden="true">
			<div class="xp-bg-gradient"></div>
			<div class="xp-bg-photo" style="background-image:url('<?php echo esc_url( $img ); ?>')"></div>
			<div class="xp-bg-glow"></div>
			<div class="xp-bg-floor"></div>
		</div>

		<div class="xp-word" aria-hidden="true"><span><?php echo esc_html( $p['word'] ); ?></span></div>

		<?php if ( 'immersive' === $p['object'] ) : ?>
			<div class="xp-bleed" aria-hidden="true">
				<img src="<?php echo esc_url( $img ); ?>" alt="" decoding="async" loading="lazy">
			</div>
		<?php endif; ?>

		<div class="xp-crops" aria-hidden="true">
			<?php foreach ( $p['crops'] as $c => $pos ) : ?>
				<span class="xp-crop xp-crop-<?php echo esc_attr( $c + 1 ); ?>" style="--pos: <?php echo esc_attr( $pos ); ?>; background-image:url('<?php echo esc_url( $img ); ?>')"></span>
			<?php endforeach; ?>
		</div>

		<div class="xp-stage">
			<div class="xp-shadow" aria-hidden="true"></div>
			<div class="xp-holder">
				<div class="xp-object">
					<div class="xp-pointer">
						<span class="xp-core xp-core-1" aria-hidden="true"></span>
						<span class="xp-core xp-core-2" aria-hidden="true"></span>
						<span class="xp-core xp-core-3" aria-hidden="true"></span>
						<span class="xp-core xp-core-4" aria-hidden="true"></span>
						<div class="xp-face xp-face-front">
							<div class="xp-lens">
								<img class="xp-photo" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>" decoding="async" <?php echo $eager ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
							</div>
							<span class="xp-sheen" aria-hidden="true"></span>
							<span class="xp-badge"><?php echo esc_html( $p['badge'] ); ?></span>
						</div>
						<div class="xp-face xp-face-back" aria-hidden="true">
							<span class="xp-back-logo"><img src="<?php echo esc_url( pf_asset_img( 'logo.jpg' ) ); ?>" alt="" loading="lazy"></span>
							<span class="xp-back-stat"><?php echo esc_html( $p['stat']['value'] . $p['stat']['suffix'] ); ?></span>
							<span class="xp-back-label"><?php echo esc_html( $p['stat']['label'] ); ?></span>
							<span class="xp-back-name"><?php echo esc_html( $p['short'] ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="xp-intro">
			<span class="xp-intro-num"><?php echo esc_html( $num ); ?><small>/<?php echo esc_html( $of ); ?></small></span>
			<span class="xp-intro-cat"><?php echo esc_html( $p['category'] ); ?></span>
			<p class="xp-intro-tag"><?php echo esc_html( $p['tagline'] ); ?></p>
		</div>

		<ul class="xp-callouts" aria-hidden="true">
			<?php foreach ( $p['features'] as $f => $feature ) : ?>
				<li class="xp-callout xp-callout-<?php echo esc_attr( $f + 1 ); ?>"><i class="xp-callout-line"></i><span><?php echo esc_html( $feature ); ?></span></li>
			<?php endforeach; ?>
		</ul>
		<div class="xp-dim" aria-hidden="true"></div>
	</div>

	<div class="xp-details">
		<div class="xp-details-inner">
			<p class="xp-eyebrow"><span><?php echo esc_html( $num ); ?></span><?php echo esc_html( $p['category'] ); ?></p>
			<h2 class="xp-title" id="<?php echo esc_attr( $title_id ); ?>" data-split-words><?php echo esc_html( $p['title'] ); ?></h2>
			<p class="xp-desc"><?php echo esc_html( $p['excerpt'] ); ?></p>

			<div class="xp-stat">
				<span class="xp-stat-value"><b class="xp-stat-num"><?php echo esc_html( $p['stat']['value'] ); ?></b><?php echo esc_html( $p['stat']['suffix'] ); ?></span>
				<span class="xp-stat-label"><?php echo esc_html( $p['stat']['label'] ); ?></span>
			</div>

			<dl class="xp-specs">
				<?php foreach ( $p['specs'] as $spec ) : ?>
					<div class="xp-spec">
						<dt><?php echo esc_html( $spec['label'] ); ?></dt>
						<dd><?php echo esc_html( $spec['value'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>

			<ul class="xp-chips">
				<?php foreach ( $p['features'] as $feature ) : ?>
					<li><?php echo esc_html( $feature ); ?></li>
				<?php endforeach; ?>
			</ul>

			<div class="xp-actions">
				<a class="xp-btn xp-btn--solid" href="<?php echo esc_url( $mail ); ?>"><span><?php echo esc_html( $p['cta_text'] ); ?></span></a>
				<a class="xp-btn xp-btn--ghost" href="<?php echo esc_url( $p['url'] ); ?>"><span>Product details</span></a>
			</div>
		</div>
	</div>
</article>
