<?php
/**
 * Noindex every non-production environment.
 *
 * Stops staging copies (e.g. *.cloudwaysapps.com) from being indexed even if
 * someone forgets the "Discourage search engines" checkbox. Production is
 * detected by WP_ENVIRONMENT_TYPE, falling back to a hostname allowlist.
 *
 * Use: add to a child theme's functions.php or a must-use plugin.
 * Set PRODUCTION_HOSTS to the live domain(s).
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wp_robots',
	function ( array $robots ) {
		$production_hosts = array( 'example.com', 'www.example.com' ); // ← edit.

		$host          = wp_parse_url( home_url(), PHP_URL_HOST );
		$is_production = 'production' === wp_get_environment_type()
			&& in_array( $host, $production_hosts, true );

		if ( ! $is_production ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}

		return $robots;
	}
);
