<?php

/**
 * Clean up WordPress defaults
 */
if (carbon_get_theme_option('wowcore_cleanup_wp_defaults')) {
	// Launching operation cleanup.
	add_action('init', 'wowcore_cleanup_head');

	// Remove global styles and SVG filters
	add_action('wp_enqueue_scripts', 'wowcore_remove_global_style_and_svg_filters', 100);

	// Remove WP version from RSS.
	add_filter('the_generator', '__return_empty_string');

	// Remove pesky injected css for recent comments widget.
	add_filter('wp_head', 'wowcore_remove_wp_widget_recent_comments_style', 1);

	// Clean up comment styles in the head.
	add_action('wp_head', 'wowcore_remove_recent_comments_style', 1);

	// Remove gutenberg block library css
	add_action('wp_enqueue_scripts', 'wowcore_remove_wp_block_library_css');

	// Cleanup head
	function wowcore_cleanup_head()
	{
		// EditURI link.
		remove_action('wp_head', 'rsd_link');

		// Category feed links.
		remove_action('wp_head', 'feed_links_extra', 3);

		// Post and comment feed links.
		remove_action('wp_head', 'feed_links', 2);

		// Windows Live Writer.
		remove_action('wp_head', 'wlwmanifest_link');

		// Canonical.
		remove_action('wp_head', 'rel_canonical', 10);

		// Shortlink.
		remove_action('wp_head', 'wp_shortlink_wp_head', 10);

		// Links for adjacent posts.
		remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);

		// WP version.
		remove_action('wp_head', 'wp_generator');

		// Emoji detection script (front-end, admin, embeds).
		remove_action('wp_head', 'print_emoji_detection_script', 7);
		remove_action('admin_print_scripts', 'print_emoji_detection_script');
		remove_action('embed_head', 'print_emoji_detection_script');

		// Emoji styles (WP 6.4+ enqueues them; print_emoji_styles kept for older versions).
		remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');
		remove_action('admin_enqueue_scripts', 'wp_enqueue_emoji_styles');
		remove_action('enqueue_embed_scripts', 'wp_enqueue_emoji_styles');
		remove_action('wp_print_styles', 'print_emoji_styles');
		remove_action('admin_print_styles', 'print_emoji_styles');

		// Emoji to image conversion in feeds and emails.
		remove_filter('the_content_feed', 'wp_staticize_emoji');
		remove_filter('comment_text_rss', 'wp_staticize_emoji');
		remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
	}

	// Remove global styles and SVG filters
	function wowcore_remove_global_style_and_svg_filters()
	{
		if (wowcore_is_plugin_active_by_slug('classic-editor')) {
			remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
			remove_action('wp_footer', 'wp_enqueue_global_styles', 1);

			global $wp_styles;

			if (!empty($wp_styles->queue)) {
				foreach ($wp_styles->queue as $handle) {
					if (strpos($handle, 'wp-block-') !== false) {
						wp_dequeue_style($handle);
						wp_deregister_style($handle);
					}
				}
			}
		}
	}

	// Remove injected CSS for recent comments widget.
	function wowcore_remove_wp_widget_recent_comments_style()
	{
		if (has_filter('wp_head', 'wp_widget_recent_comments_style')) {
			remove_filter('wp_head', 'wp_widget_recent_comments_style');
		}
	}

	// Remove injected CSS from recent comments widget.
	function wowcore_remove_recent_comments_style()
	{
		global $wp_widget_factory;
		if (isset($wp_widget_factory->widgets['WP_Widget_Recent_Comments'])) {
			remove_action('wp_head', array(
				$wp_widget_factory->widgets['WP_Widget_Recent_Comments'],
				'recent_comments_style'
			));
		}
	}

	// Remove gutenberg block library css
	function wowcore_remove_wp_block_library_css()
	{
		if (wowcore_is_plugin_active_by_slug('classic-editor')) {
			wp_dequeue_style('wp-block-library');
		}
	}

	// Hide block-only Appearance screens (Design/Patterns, Fonts) when Classic Editor is active
	if (wowcore_is_plugin_active_by_slug('classic-editor')) {
		add_action('admin_menu', function () {
			remove_submenu_page('themes.php', 'site-editor.php');
			remove_submenu_page('themes.php', 'site-editor.php?p=/pattern');
			remove_submenu_page('themes.php', 'font-library.php');
		}, 999);

		// Block direct URL access too
		add_action('admin_init', function () {
			global $pagenow;

			if (in_array($pagenow, ['site-editor.php', 'font-library.php'], true)) {
				wp_safe_redirect(admin_url());
				exit;
			}
		});
	}
}
