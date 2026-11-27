<?php
/**
 * Keep the last N revisions per post.
 *
 * Page builders save large revisions; capping them keeps the database lean.
 * (Alternatively define WP_POST_REVISIONS in wp-config.php.)
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wp_revisions_to_keep',
	function () {
		return 10;
	}
);
