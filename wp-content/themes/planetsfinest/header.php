<?php
/**
 * Header template for Planet's Finest (matching planetspick.com 3-row layout)
 *
 * @package PlanetsFinest
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url     = pf_asset_img( 'logo.jpg' );
$home_url     = home_url( '/' );
$about_url    = home_url( '/about-planets-finest/' );
$products_url = home_url( '/our-products/' );
$recipes_url  = home_url( '/recipe/' );
$journals_url = home_url( '/journals/' );
$contact_url  = home_url( '/contact-us/' );

$product_categories = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
	)
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="pf-header" id="site-header">
	<!-- Row 1: Top Utility Bar -->
	<div class="pf-topbar">
		<div class="pf-topbar-inner">
			<div class="pf-topbar-tagline">
				<span><span class="pf-dot">●</span> Planet's Finest — Naturally, Better</span>
				<span>|</span>
				<span>100% Certified Organic Export Products from Sri Lanka</span>
			</div>
			<div class="pf-social-icons" aria-label="Social Media Links">
				<a href="https://facebook.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-fb" title="Facebook" aria-label="Facebook">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M15 3h3V0h-3c-3.3 0-6 2.7-6 6v3H6v3h3v12h3V12h3l1-3h-4V6c0-1.7 1.3-3 3-3z"/></svg>
				</a>
				<a href="https://pinterest.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-pin" title="Pinterest" aria-label="Pinterest">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.4 0 0 5.4 0 12c0 5.1 3.2 9.4 7.6 11.2-.1-.9-.2-2.4 0-3.4.2-.9 1.4-6 1.4-6s-.4-.7-.4-1.8c0-1.7 1-2.9 2.2-2.9 1 0 1.5.8 1.5 1.7 0 1-.7 2.6-1 4-.3 1.2.6 2.2 1.8 2.2 2.1 0 3.8-2.2 3.8-5.5 0-2.9-2.1-4.9-5-4.9-3.4 0-5.4 2.6-5.4 5.2 0 1 .4 2.1.9 2.7.1.1.1.2.1.3-.1.4-.3 1.2-.3 1.4-.1.2-.2.3-.4.2-1.5-.7-2.4-2.9-2.4-4.6 0-3.8 2.7-7.2 7.9-7.2 4.1 0 7.4 3 7.4 6.9 0 4.1-2.6 7.5-6.2 7.5-1.2 0-2.4-.6-2.8-1.4l-.8 2.9c-.3 1.1-1 2.4-1.5 3.3 1.1.3 2.3.5 3.6.5 6.6 0 12-5.4 12-12S18.6 0 12 0z"/></svg>
				</a>
				<a href="https://linkedin.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-in" title="LinkedIn" aria-label="LinkedIn">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.5 8h4V24h-4V8zm7.5 0h3.8v2.2h.1c.5-1 1.8-2.2 3.8-2.2 4 0 4.8 2.6 4.8 6V24h-4v-8.8c0-2.1 0-4.8-2.9-4.8s-3.4 2.3-3.4 4.6V24H8V8z"/></svg>
				</a>
				<a href="https://instagram.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-ig" title="Instagram" aria-label="Instagram">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1.1.4 2.2.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.9c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1.1.4-2.2.4-1.3.1-1.6.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.2-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1.1-.4-2.2-.1-1.3-.1-1.6-.1-4.9s0-3.6.1-4.9c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1.1-.4 2.2-.4 1.3-.1 1.6-.1 4.9-.1M12 0C8.7 0 8.3 0 7.1.1 5.8.1 4.9.3 4.1.6c-.8.3-1.5.7-2.2 1.4C1.2 2.7.8 3.4.5 4.1.3 4.9.1 5.8.1 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.1 1.3.2 2.2.6 2.9.3.8.7 1.5 1.4 2.2.7.7 1.4 1.1 2.2 1.4.8.3 1.6.5 2.9.6 1.2.1 1.6.1 4.8.1s3.7 0 4.9-.1c1.3-.1 2.2-.2 2.9-.6.8-.3 1.5-.7 2.2-1.4.7-.7 1.1-1.4 1.4-2.2.3-.8.5-1.6.6-2.9.1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.1-1.3-.2-2.2-.6-2.9-.3-.8-.7-1.5-1.4-2.2C21.3 1.2 20.6.8 19.9.5 19.1.3 18.2.1 16.9.1 15.7 0 15.3 0 12 0zm0 5.8c-3.4 0-6.2 2.8-6.2 6.2s2.8 6.2 6.2 6.2 6.2-2.8 6.2-6.2-2.8-6.2-6.2-6.2zm0 10.2c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4zm6.4-11.8c-.8 0-1.4.6-1.4 1.4s.6 1.4 1.4 1.4 1.4-.6 1.4-1.4-.6-1.4-1.4-1.4z"/></svg>
				</a>
				<a href="https://youtube.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-yt" title="YouTube" aria-label="YouTube">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2c-.3-1-1.1-1.8-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5C1.6 4.4.8 5.2.5 6.2 0 8.1 0 12 0 12s0 3.9.5 5.8c.3 1 1.1 1.8 2.1 2.1 1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5c1-.3 1.8-1.1 2.1-2.1.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
				</a>
				<a href="https://twitter.com" target="_blank" rel="noopener" class="pf-social-icon pf-social-tw" title="Twitter" aria-label="Twitter">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M24 4.6c-.9.4-1.8.7-2.8.8 1-.6 1.8-1.6 2.2-2.7-1 .6-2 1-3.1 1.2-.9-1-2.2-1.6-3.6-1.6-2.7 0-4.9 2.2-4.9 4.9 0 .4 0 .8.1 1.1C7.7 8.1 4.1 6.1 1.7 3.1c-.4.7-.7 1.6-.7 2.5 0 1.7.9 3.2 2.2 4.1-.8 0-1.6-.2-2.2-.6v.1c0 2.4 1.7 4.4 3.9 4.8-.4.1-.8.2-1.3.2-.3 0-.6 0-.9-.1.6 2 2.4 3.4 4.6 3.4-1.7 1.3-3.8 2.1-6.1 2.1-.4 0-.8 0-1.2-.1 2.2 1.4 4.8 2.2 7.5 2.2 9.1 0 14-7.5 14-14v-.6c1-.7 1.8-1.6 2.5-2.5z"/></svg>
				</a>
			</div>
		</div>
	</div>

	<!-- Row 2: Main Sticky Navigation Bar with Overhanging Logo Card -->
	<div class="pf-navbar-wrapper" id="pf-sticky-navbar">
		<div class="pf-navbar-inner">
			<!-- Left Column: Overhanging Rounded White Logo Card -->
			<div class="pf-logo-col">
				<a href="<?php echo esc_url( $home_url ); ?>" class="pf-logo-card" title="<?php bloginfo( 'name' ); ?>">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="Planet's Finest — Naturally, Better">
				</a>
			</div>

			<!-- Center Column: Primary Navigation Links (matching planetspick.com) -->
			<nav class="pf-nav-col" aria-label="Primary Navigation">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'pf-nav-menu',
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<ul class="pf-nav-menu">
						<li class="<?php echo is_front_page() ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( $home_url ); ?>">HOME</a>
						</li>
						<li class="menu-item-has-children <?php echo is_page( 'about-planets-finest' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( $about_url ); ?>">ABOUT US <span class="pf-nav-caret">▼</span></a>
							<ul class="sub-menu">
								<li><a href="<?php echo esc_url( $about_url ); ?>">Our Organic Story</a></li>
								<li><a href="<?php echo esc_url( $home_url . '#our-certifications' ); ?>">Quality &amp; Certifications</a></li>
								<li><a href="<?php echo esc_url( $home_url . '#about-us' ); ?>">Sustainable Farming</a></li>
							</ul>
						</li>
						<li class="menu-item-has-children <?php echo ( is_page( 'our-products' ) || ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( $products_url ); ?>">OUR PRODUCTS <span class="pf-nav-caret">▼</span></a>
							<ul class="sub-menu">
								<li><a href="<?php echo esc_url( $products_url ); ?>">All Organic Products</a></li>
								<li><a href="<?php echo esc_url( $home_url . '#our-products' ); ?>">Coconut Oil &amp; Milk</a></li>
								<li><a href="<?php echo esc_url( $home_url . '#our-products' ); ?>">Coconut Whipping Cream</a></li>
								<li><a href="<?php echo esc_url( $home_url . '#our-products' ); ?>">Coconut Flour &amp; Sugar</a></li>
								<li><a href="<?php echo esc_url( $home_url . '#our-products' ); ?>">Young Jackfruit (BBQ &amp; Brine)</a></li>
								<li><a href="<?php echo esc_url( $home_url . '#most-viewed-product' ); ?>">King Coconut Water</a></li>
							</ul>
						</li>
						<li class="<?php echo is_page( 'recipe' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( $recipes_url ); ?>">RECIPES</a>
						</li>
						<li class="<?php echo is_page( 'journals' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( $journals_url ); ?>">JOURNALS</a>
						</li>
						<li class="<?php echo is_page( 'contact-us' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( $contact_url ); ?>">CONTACT US</a>
						</li>
					</ul>
					<?php
				}
				?>
			</nav>

			<!-- Right Column: Quick Export Inquiry CTA -->
			<div class="pf-header-right-col">
				<button type="button" class="pf-header-inquiry-btn" data-open-qa-modal="true">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
					Inquire Now
				</button>
			</div>
		</div>
	</div>

	<!-- Row 3: Centered Product Search Bar Row (matching planetspick.com) -->
	<div class="pf-searchbar-row">
		<div class="pf-searchbar-container">
			<form role="search" method="get" class="pf-search-form" action="<?php echo esc_url( $home_url ); ?>">
				<input type="search" class="pf-search-input" placeholder="Search for products" value="<?php echo get_search_query(); ?>" name="s" aria-label="Search for products" />
				<input type="hidden" name="post_type" value="product" />
				<div class="pf-search-category-wrap">
					<select name="product_cat" class="pf-search-category-select" aria-label="Select Product Category">
						<option value="">SELECT CATEGORY</option>
						<?php
						if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) {
							foreach ( $product_categories as $cat ) {
								if ( 'uncategorized' === $cat->slug ) {
									continue;
								}
								printf(
									'<option value="%1$s" %2$s>%3$s</option>',
									esc_attr( $cat->slug ),
									selected( isset( $_GET['product_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['product_cat'] ) ) : '', $cat->slug, false ),
									esc_html( $cat->name )
								);
							}
						} else {
							?>
							<option value="coconut-oil">Coconut Oil</option>
							<option value="coconut-milk-cream">Coconut Milk &amp; Cream</option>
							<option value="flour-sugar">Coconut Flour &amp; Sugar</option>
							<option value="jackfruit-products">Jackfruit Products</option>
							<option value="king-coconut-water">King Coconut Water</option>
							<?php
						}
						?>
					</select>
				</div>
				<button type="submit" class="pf-search-submit" aria-label="Search">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
				</button>
			</form>
		</div>
	</div>
</header>
