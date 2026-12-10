<?php
/**
 * Showcase manifesto: scroll-lit statement between hero and the product theater.
 *
 * @var array $products
 * @var array $copy
 * @var int   $total
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="xp-manifesto" id="xp-manifesto" aria-label="Our promise">
	<div class="xp-manifesto-inner">
		<p class="xp-manifesto-eyebrow"><?php echo esc_html( $copy['manifesto_eyebrow'] ); ?></p>
		<p class="xp-manifesto-text" data-words><?php echo esc_html( $copy['manifesto'] ); ?></p>
		<ul class="xp-manifesto-stats">
			<?php foreach ( $copy['manifesto_stats'] as $st ) : ?>
				<li>
					<b data-count="<?php echo esc_attr( $st['value'] ); ?>"<?php echo '' !== $st['suffix'] ? ' data-suffix="' . esc_attr( $st['suffix'] ) . '"' : ''; ?>><?php echo esc_html( $st['value'] . $st['suffix'] ); ?></b>
					<span><?php echo esc_html( $st['label'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
