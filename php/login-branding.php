<?php
/**
 * Brand the wp-login.php screen with the site logo.
 *
 * Uses the Custom Logo set in the Customizer, if there is one, and points the
 * logo link at the home page instead of wordpress.org.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'login_enqueue_scripts',
	function () {
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( ! $logo_id ) {
			return;
		}
		$src = wp_get_attachment_image_url( $logo_id, 'medium' );
		if ( ! $src ) {
			return;
		}
		printf(
			'<style>#login h1 a{background-image:url(%s);background-size:contain;background-position:center;width:100%%;height:90px;}</style>',
			esc_url( $src )
		);
	}
);

add_filter( 'login_headerurl', 'home_url' );
add_filter(
	'login_headertext',
	function () {
		return get_bloginfo( 'name' );
	}
);
