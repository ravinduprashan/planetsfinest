<?php
/**
 * Showcase minimal footer.
 *
 * @var array $copy
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="xp-footer">
	<div class="xp-footer-inner">
		<a class="xp-brand xp-brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="xp-brand-chip"><img src="<?php echo esc_url( pf_asset_img( 'logo.jpg' ) ); ?>" alt="" width="40" height="40" loading="lazy"></span>
			<span class="xp-brand-name">Planet's Finest</span>
		</a>
		<address class="xp-footer-contact">
			<span><?php echo esc_html( $copy['address'] ); ?></span>
			<a href="mailto:<?php echo esc_attr( $copy['email'] ); ?>"><?php echo esc_html( $copy['email'] ); ?></a>
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $copy['phone'] ) ); ?>"><?php echo esc_html( $copy['phone'] ); ?></a>
		</address>
		<nav class="xp-footer-links" aria-label="Footer">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Classic site</a>
			<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Products</a>
			<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact</a>
		</nav>
		<p class="xp-footer-copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Planet's Finest — Naturally, Better.</p>
	</div>
</footer>
