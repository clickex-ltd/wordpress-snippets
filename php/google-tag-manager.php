<?php
/**
 * Google Tag Manager container, without a plugin.
 *
 * Outputs the GTM <head> script and the <noscript> fallback after <body>.
 * Skips logged-in administrators so internal visits don't pollute data,
 * and skips the Bricks / Breakdance builders.
 *
 * Use: set CLICKEX_GTM_ID (e.g. in wp-config.php) or edit the default below.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Container ID, or empty string when tracking should be off.
 *
 * @return string
 */
function clickex_gtm_id() {
	$id = defined( 'CLICKEX_GTM_ID' ) ? CLICKEX_GTM_ID : ''; // e.g. 'GTM-XXXXXXX'.
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

/**
 * Whether GTM should load on this request.
 *
 * @return bool
 */
function clickex_gtm_should_load() {
	if ( '' === clickex_gtm_id() || current_user_can( 'manage_options' ) ) {
		return false;
	}
	if ( function_exists( 'bricks_is_builder' ) && bricks_is_builder() ) {
		return false;
	}
	if ( isset( $_GET['breakdance'] ) || isset( $_GET['breakdance_iframe'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	return true;
}

add_action(
	'wp_head',
	function () {
		if ( ! clickex_gtm_should_load() ) {
			return;
		}
		$id = esc_js( clickex_gtm_id() );
		echo "<!-- Google Tag Manager -->\n";
		echo "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{$id}');</script>\n";
	},
	1
);

add_action(
	'wp_body_open',
	function () {
		if ( ! clickex_gtm_should_load() ) {
			return;
		}
		printf(
			'<noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n",
			esc_url( 'https://www.googletagmanager.com/ns.html?id=' . clickex_gtm_id() )
		);
	}
);
