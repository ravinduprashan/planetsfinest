<?php
/**
 * Footer template for Planet's Finest (matching planetspick.com layout)
 *
 * @package PlanetsFinest
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$front_id     = (int) get_option( 'page_on_front' );
$company_name = pf_field( 'footer_company_name', $front_id, "Planet's Finest Holdings (Pvt) Ltd" );
$address      = pf_field( 'footer_address', $front_id, 'Coconut Triangle Organic Estate, Kurunegala 60000, Sri Lanka' );
$phone_1      = pf_field( 'footer_phone_1', $front_id, '+94 112 465 735' );
$phone_2      = pf_field( 'footer_phone_2', $front_id, '+94 773 699 366' );
$email        = pf_field( 'footer_email', $front_id, 'sales@planetsfinest.com' );
?>

<footer class="pf-footer" id="site-footer">
	<!-- Row 1: Value-Prop Bar (#F7F7F7) -->
	<div class="pf-footer-valuebar">
		<div class="pf-valuebar-grid">
			<div class="pf-valuebar-item">
				<span class="pf-valuebar-icon">✓</span>
				<span>100% ORGANIC</span>
			</div>
			<div class="pf-valuebar-item">
				<span class="pf-valuebar-icon">★</span>
				<span>LATEST TECHNOLOGY</span>
			</div>
			<div class="pf-valuebar-item">
				<span class="pf-valuebar-icon">♥</span>
				<span>PREMIUM AND HEALTHY PRODUCTS</span>
			</div>
		</div>
	</div>

	<!-- Row 2: Newsletter & Q&A Split -->
	<div class="pf-footer-split">
		<div class="pf-footer-newsletter">
			<div class="pf-split-eyebrow">HANDCRAFTED WITH INTEGRITY</div>
			<h3 class="pf-split-heading">Join Our Newsletter</h3>
			<form class="pf-newsletter-form" onsubmit="event.preventDefault(); this.querySelector('.pf-newsletter-btn').textContent='✓ SUBSCRIBED!';">
				<span class="pf-newsletter-icon">✉</span>
				<input type="email" class="pf-newsletter-input" placeholder="Your Email Address" required aria-label="Your Email Address">
				<button type="submit" class="pf-newsletter-btn">✓ CONFIRM</button>
			</form>
		</div>
		<div class="pf-footer-qa">
			<div class="pf-split-eyebrow">PLANET'S FINEST Q&amp;A SESSION</div>
			<h3 class="pf-split-heading">Have a Question?</h3>
			<button type="button" class="pf-qa-btn" data-open-qa-modal="true">
				WRITE A MESSAGE
			</button>
		</div>
	</div>

	<!-- Row 3: 3-Column Info & Links Row (#F7F7F7) -->
	<div class="pf-footer-main">
		<div class="pf-footer-cols">
			<!-- Col 1: Company Address & Contact -->
			<div class="pf-footer-col">
				<h4><?php echo esc_html( $company_name ); ?></h4>
				<ul class="pf-footer-contact-list">
					<li>
						<strong>Address:</strong>
						<span><?php echo esc_html( $address ); ?></span>
					</li>
					<li>
						<strong>Phone:</strong>
						<span><?php echo esc_html( $phone_1 ); ?> / <?php echo esc_html( $phone_2 ); ?></span>
					</li>
					<li>
						<strong>Email:</strong>
						<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</li>
				</ul>
				<div class="pf-social-icons">
					<a href="https://facebook.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-fb" aria-label="Facebook">f</a>
					<a href="https://pinterest.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-pin" aria-label="Pinterest">P</a>
					<a href="https://linkedin.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-in" aria-label="LinkedIn">in</a>
					<a href="https://instagram.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-ig" aria-label="Instagram">IG</a>
					<a href="https://youtube.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-yt" aria-label="YouTube">▶</a>
					<a href="https://twitter.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-tw" aria-label="Twitter">𝕏</a>
				</div>
			</div>

			<!-- Col 2: Our Products -->
			<div class="pf-footer-col">
				<h4>OUR PRODUCTS</h4>
				<ul class="pf-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Organic Virgin Coconut Oil</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Organic King Coconut Water</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Organic Coconut Milk</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Organic Coconut Whipping Cream</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Organic Coconut Sugar &amp; Flour</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Young Jackfruit in BBQ Sauce</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Young Jackfruit in Brine</a></li>
				</ul>
			</div>

			<!-- Col 3: Quick Links -->
			<div class="pf-footer-col">
				<h4>QUICK LINKS</h4>
				<ul class="pf-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/about-planets-finest/' ) ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Our Products</a></li>
					<li><a href="<?php echo esc_url( home_url( '/recipe/' ) ); ?>">Recipes</a></li>
					<li><a href="<?php echo esc_url( home_url( '/journals/' ) ); ?>">Journals</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a></li>
					<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
				</ul>
			</div>
		</div>
	</div>

	<!-- Row 4: Copyright Bar -->
	<div class="pf-footer-bottom">
		<div class="pf-footer-bottom-inner">
			<div>COPYRIGHT &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> PLANET'S FINEST — NATURALLY, BETTER. ALL RIGHTS RESERVED.</div>
			<div>Custom WordPress + WooCommerce + ACF Theme for Planet's Finest</div>
		</div>
	</div>
</footer>

<!-- Floating Green WhatsApp Button (bottom-right) -->
<a href="https://wa.me/94773699366" target="_blank" rel="noopener" class="pf-floating-whatsapp" title="Chat with Planet's Finest on WhatsApp" aria-label="WhatsApp Chat">
	<svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.67-.62-2.94-1.27-4.86-4.23-5.01-4.43-.15-.2-1.2-1.59-1.2-3.04 0-1.45.76-2.16 1.03-2.46.27-.3.59-.37.79-.37.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.59.84 2.04.91 2.19.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.35.07.12.07.72-.17 1.4z"/></svg>
</a>

<!-- Floating Scroll-to-Top Button (bottom-left) -->
<button type="button" class="pf-scroll-top" id="pf-scroll-top" title="Scroll to top" aria-label="Scroll to top">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
</button>

<!-- Q&A / Export Inquiry Modal -->
<div class="pf-modal-backdrop" id="pf-qa-modal" aria-hidden="true">
	<div class="pf-modal-box">
		<button type="button" class="pf-modal-close" id="pf-qa-modal-close" aria-label="Close">&times;</button>
		<div class="pf-split-eyebrow">PLANET'S FINEST — NATURALLY, BETTER</div>
		<h3 class="pf-split-heading" style="margin-bottom: 14px;">Send Us an Inquiry</h3>
		<p style="font-size: 14px; margin-bottom: 18px;">Interested in bulk export, private labeling, or retail distribution of Planet's Finest organic products? Send us a message below.</p>
		<form class="pf-modal-form" onsubmit="event.preventDefault(); this.innerHTML='<div style=\'padding:22px;background:#F4F8FB;border-radius:8px;color:#223B86;font-weight:700;text-align:center;\'>✓ Thank you! Your message has been received by Planet\'s Finest Export Team.</div>';">
			<input type="text" placeholder="Your Full Name *" required>
			<input type="email" placeholder="Your Email Address *" required>
			<input type="text" placeholder="Product of Interest (e.g., Virgin Coconut Oil, Jackfruit BBQ)">
			<textarea rows="4" placeholder="Your Question or Order Inquiry *" required></textarea>
			<button type="submit" class="pf-btn-primary" style="width: 100%; justify-content: center; border: none; cursor: pointer;">SEND MESSAGE</button>
		</form>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
