<?php

/**
 * Remove Posts from WP admin panel
 */
if (carbon_get_theme_option('wowcore_disable_default_post_type')) {
	add_action('admin_menu', function () {
		remove_menu_page('edit.php');
	});

	// Block direct access to the Posts list and "Add New Post" screens.
	$wowcore_block_posts_screen = function () {
		global $typenow;

		if ($typenow === 'post') {
			wp_safe_redirect(admin_url());
			exit;
		}
	};

	add_action('load-edit.php', $wowcore_block_posts_screen);
	add_action('load-post-new.php', $wowcore_block_posts_screen);
}

/**
 * Disable theme and plugin editors
 */
if (carbon_get_theme_option('wowcore_disable_file_edit') && ! defined('DISALLOW_FILE_EDIT')) {
	define('DISALLOW_FILE_EDIT', true);
}

/**
 * Disable Full Site Editing
 */
if ( carbon_get_theme_option( 'wowcore_disable_fse' ) ) {
	add_action( 'admin_menu', function () {
		remove_submenu_page( 'themes.php', 'site-editor.php' );
	} );
}

/**
 * Disable comments
 */
if (carbon_get_theme_option('wowcore_disable_comments')) {
	// Redirect any user trying to access comments page
	add_action('admin_init', function () {
		global $pagenow;

		if ($pagenow === 'edit-comments.php' || $pagenow === 'options-discussion.php') {
			wp_redirect(admin_url());
			exit;
		}

		// Remove comments metabox from dashboard
		remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

		// Disable support for comments and trackbacks in post types
		foreach (get_post_types() as $post_type) {
			if (post_type_supports($post_type, 'comments')) {
				remove_post_type_support($post_type, 'comments');
				remove_post_type_support($post_type, 'trackbacks');
			}
		}
	});

	// Close comments on the front-end
	add_filter('comments_open', '__return_false', 20, 2);
	add_filter('pings_open', '__return_false', 20, 2);

	// Hide existing comments
	add_filter('comments_array', '__return_empty_array', 10, 2);

	// Remove comments page and option page in menu
	add_action('admin_menu', function () {
		remove_menu_page('edit-comments.php');
		remove_submenu_page('options-general.php', 'options-discussion.php');
	});

	// Remove comments links from admin bar
	add_action('init', function () {
		if (is_admin_bar_showing()) {
			remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
		}
	});
}

/**
 * Hide Widgets page
 */
if (carbon_get_theme_option('wowcore_hide_widgets_page')) {
	add_action('admin_init', function () {
		global $pagenow;

		if ($pagenow === 'widgets.php') {
			wp_redirect(admin_url());
			exit;
		}
	});

	add_action('admin_menu', function () {
		remove_submenu_page('themes.php', 'widgets.php');
	});
}

/**
 * Change upload size limit
 */
if (carbon_get_theme_option('wowcore_upload_size_limit')) {
	add_filter('upload_size_limit', function () {
		$size_in_bytes = carbon_get_theme_option('wowcore_upload_size_limit');

		return $size_in_bytes * 1024 * 1024;
	});
}

/**
 * Email shortcode encrypt.
 */
if (carbon_get_theme_option('wowcore_encrypt_email_shortcode')) {
	add_shortcode('email', function ($atts = [], $content = null) {
		$atts       = array_change_key_case((array) $atts, CASE_LOWER);
		$array_atts = shortcode_atts(
			array(
				'title' => '',
			),
			$atts
		);

		if (! is_email($content)) {
			return;
		}

		$content    = antispambot($content);
		$email_link = sprintf('mailto:%s', $content);
		$label      = $array_atts['title'] ? $array_atts['title'] : $content;

		return sprintf('<a href="%s">%s</a>', esc_url($email_link, array('mailto')), esc_html($label));
	});
}

/**
 * Pretty Search URL
 */
add_action('init', function () {
	add_rewrite_rule(
		'^search/(.+)/?$',
		'index.php?s=$matches[1]',
		'top'
	);
	add_rewrite_rule(
		'^suche/(.+)/?$',
		'index.php?s=$matches[1]',
		'top'
	);
});

if (carbon_get_theme_option('wowcore_encrypt_pretty_search_url')) {
	add_action('template_redirect', function () {
		if (is_search() && ! empty($_GET['s'])) {
			wp_redirect(home_url(__('/search/')) . urlencode(get_query_var('s')));
			exit();
		}
	});
}
