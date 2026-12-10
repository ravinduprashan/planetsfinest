<?php
/**
 * Showcase HUD: top bar, progress, side rail, full-screen collection menu.
 *
 * @var array $products
 * @var array $copy
 * @var int   $total
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$first = $products[0] ?? null;
?>
<header class="xp-nav" id="xp-nav" data-tone="dark">
	<a class="xp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Planet's Finest — classic home page">
		<span class="xp-brand-chip"><img src="<?php echo esc_url( pf_asset_img( 'logo.jpg' ) ); ?>" alt="" width="40" height="40"></span>
		<span class="xp-brand-name">Planet's Finest</span>
	</a>

	<div class="xp-ticker" aria-live="polite">
		<span class="xp-ticker-count"><b class="xp-ticker-index">01</b><i>/</i><?php echo esc_html( str_pad( (string) $total, 2, '0', STR_PAD_LEFT ) ); ?></span>
		<span class="xp-ticker-name"><?php echo esc_html( $first ? $first['short'] : '' ); ?></span>
	</div>

	<div class="xp-nav-actions">
		<a class="xp-nav-link" href="mailto:<?php echo esc_attr( $copy['email'] ); ?>?subject=<?php echo rawurlencode( "Planet's Finest export enquiry" ); ?>">Enquire</a>
		<button type="button" class="xp-menu-btn" aria-expanded="false" aria-controls="xp-menu">
			<span class="xp-menu-btn-label">Collection</span>
			<span class="xp-menu-btn-icon" aria-hidden="true"><i></i><i></i></span>
		</button>
	</div>
</header>

<div class="xp-progress" aria-hidden="true"><span></span></div>

<nav class="xp-rail" aria-label="Jump to product">
	<?php foreach ( $products as $i => $p ) : ?>
		<a class="xp-rail-dot" href="#xp-<?php echo esc_attr( $p['slug'] ); ?>" data-jump="<?php echo esc_attr( $i ); ?>">
			<span class="xp-rail-label"><?php echo esc_html( $p['short'] ); ?></span>
			<span class="screen-reader-text"><?php echo esc_html( $p['title'] ); ?></span>
		</a>
	<?php endforeach; ?>
</nav>

<div class="xp-menu" id="xp-menu" aria-hidden="true">
	<div class="xp-menu-inner">
		<p class="xp-menu-eyebrow">The collection — <?php echo esc_html( $total ); ?> organic products</p>
		<ol class="xp-menu-list">
			<?php foreach ( $products as $i => $p ) : ?>
				<li style="--d: <?php echo esc_attr( $i ); ?>">
					<a href="#xp-<?php echo esc_attr( $p['slug'] ); ?>" data-jump="<?php echo esc_attr( $i ); ?>" style="--accent: <?php echo esc_attr( $p['accent'] ); ?>">
						<span class="xp-menu-num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="xp-menu-name"><?php echo esc_html( $p['title'] ); ?></span>
						<span class="xp-menu-cat"><?php echo esc_html( $p['category'] ); ?></span>
						<span class="xp-menu-thumb"><img src="<?php echo esc_url( $p['image_url'] ); ?>" alt="" loading="lazy" decoding="async"></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
		<div class="xp-menu-foot">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Classic website</a>
			<a href="mailto:<?php echo esc_attr( $copy['email'] ); ?>"><?php echo esc_html( $copy['email'] ); ?></a>
		</div>
	</div>
</div>
