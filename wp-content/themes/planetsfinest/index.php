<?php
/**
 * Main Index Template for Planet's Finest
 *
 * @package PlanetsFinest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_front_page() || is_home() ) {
	require get_template_directory() . '/template-home.php';
	return;
}

get_header();
?>

<div class="pf-page-banner">
	<div class="pf-container">
		<h1><?php wp_title( '' ); ?></h1>
		<p>Planet's Finest — Certified Organic Ceylon Superfoods</p>
	</div>
</div>

<div class="pf-page-content">
	<div class="pf-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article style="margin-bottom: 35px; padding-bottom: 25px; border-bottom: 1px solid #EEE;">
					<h2 style="font-family: var(--font-condensed); color: var(--pf-navy); margin-bottom: 10px;">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<div><?php the_excerpt(); ?></div>
				</article>
				<?php
			endwhile;
		else :
			echo '<p>No entries found.</p>';
		endif;
		?>
	</div>
</div>

<?php
get_footer();
