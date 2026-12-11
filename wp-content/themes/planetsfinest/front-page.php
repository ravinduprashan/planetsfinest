<?php
/**
 * Front Page Template for Planet's Finest
 *
 * Respects the assigned Page Template of the static Front Page (e.g.
 * template-showcase.php) and falls back to the classic template-home.php.
 *
 * @package PlanetsFinest
 */

$front_id = (int) get_option( 'page_on_front' );
$template = $front_id ? get_page_template_slug( $front_id ) : '';

if ( $template && 0 === validate_file( $template ) && file_exists( get_template_directory() . '/' . $template ) ) {
	require get_template_directory() . '/' . $template;
	return;
}

require get_template_directory() . '/template-home.php';
