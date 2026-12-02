<?php

/**
 * Check if a plugin is active passing only the slug
 *
 * @param $plugin_slug
 *
 * @return bool
 */
function wowcore_is_plugin_active_by_slug($plugin_slug): bool
{
	// Read the active plugin list from options (already in memory) instead of scanning plugin files on disk.
	$active = (array) get_option('active_plugins', []);

	if (is_multisite()) {
		$active = array_merge($active, array_keys((array) get_site_option('active_sitewide_plugins', [])));
	}

	foreach ($active as $plugin_file) {
		// Match the plugin folder exactly, e.g. "classic-editor/classic-editor.php".
		if (strpos($plugin_file, $plugin_slug . '/') === 0) {
			return true;
		}
	}

	return false;
}

/**
 * Get hosting max file size
 *
 * @return string
 */
function wowcore_get_hosting_max_filesize(): string
{
	$ini_size = ini_get("upload_max_filesize");

	if (! $ini_size) {
		$ini_size = 'unknown';
	} elseif (is_numeric($ini_size)) {
		$ini_size .= ' bytes';
	} else {
		$ini_size .= 'B';
	}

	return $ini_size;
}
