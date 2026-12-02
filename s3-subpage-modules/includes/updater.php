<?php
/**
 * GitHub updater.
 *
 * Lets WordPress offer new versions of this plugin from the releases of the
 * public GitHub repo, so the normal "update available" notice appears on the
 * Plugins screen and Dashboard > Updates.
 *
 * How it works: WordPress asks for plugin updates about twice a day. On that
 * check this file asks GitHub for the repo's latest published release, compares
 * its tag (v0.1.31 -> 0.1.31) with the installed S3SP_VERSION, and if the
 * release is newer hands WordPress the release's zip as the update package.
 * The zip is attached to each release by the repo's GitHub Action
 * (.github/workflows/release.yml), so a release without that zip is never
 * offered. Nothing is sent to GitHub except the request itself.
 *
 * To point a site at a different repo, define S3SP_GH_REPO in wp-config.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'S3SP_GH_REPO' ) ) {
	define( 'S3SP_GH_REPO', 'tresio/wp-subpage-modules-plugin' );
}
// The zip the GitHub Action attaches to every release.
define( 'S3SP_GH_ASSET', 's3e-subpage-modules.zip' );
// Folder and main file WordPress knows this plugin by.
define( 'S3SP_SLUG', 's3-subpage-modules' );
define( 'S3SP_BASENAME', S3SP_SLUG . '/s3-subpage-modules.php' );
define( 'S3SP_GH_CACHE', 's3sp_gh_release' );

/**
 * Validate one release from GitHub's API and boil it down to what the updater
 * needs, or return null when it should not be offered (draft, pre-release,
 * odd tag, no zip attached, or a zip hosted anywhere but this repo).
 */
function s3sp_gh_parse_release( $data ) {
	if ( ! is_array( $data ) || empty( $data['tag_name'] ) || ! empty( $data['draft'] ) || ! empty( $data['prerelease'] ) ) {
		return null;
	}
	$version = ltrim( (string) $data['tag_name'], 'vV' );
	if ( ! preg_match( '/^\d+\.\d+(\.\d+)?$/', $version ) ) {
		return null;
	}
	$prefix  = 'https://github.com/' . S3SP_GH_REPO . '/releases/download/';
	$package = '';
	foreach ( (array) ( isset( $data['assets'] ) ? $data['assets'] : array() ) as $asset ) {
		if ( is_array( $asset ) && isset( $asset['name'], $asset['browser_download_url'] ) && S3SP_GH_ASSET === $asset['name'] && 0 === strpos( (string) $asset['browser_download_url'], $prefix ) ) {
			$package = (string) $asset['browser_download_url'];
			break;
		}
	}
	if ( '' === $package ) {
		return null;
	}
	return array(
		'version'   => $version,
		'package'   => $package,
		'url'       => 'https://github.com/' . S3SP_GH_REPO,
		'notes'     => isset( $data['body'] ) ? (string) $data['body'] : '',
		'published' => isset( $data['published_at'] ) ? (string) $data['published_at'] : '',
	);
}

/**
 * The latest release, from a 6 hour cache. A failed or empty answer is cached for
 * 1 hour so a GitHub hiccup is not retried on every page load.
 */
function s3sp_gh_latest_release() {
	$cached = get_transient( S3SP_GH_CACHE );
	if ( false !== $cached ) {
		return is_array( $cached ) ? $cached : null;
	}
	$res  = wp_remote_get(
		'https://api.github.com/repos/' . S3SP_GH_REPO . '/releases/latest',
		array(
			'timeout' => 8,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'S3E-Subpage-Modules/' . S3SP_VERSION,
			),
		)
	);
	$info = null;
	if ( ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) ) {
		$info = s3sp_gh_parse_release( json_decode( wp_remote_retrieve_body( $res ), true ) );
	}
	set_transient( S3SP_GH_CACHE, null === $info ? 'none' : $info, null === $info ? HOUR_IN_SECONDS : 6 * HOUR_IN_SECONDS );
	return $info;
}

function s3sp_gh_clear_cache() {
	delete_transient( S3SP_GH_CACHE );
}

/** Add this plugin to WordPress's list of available updates when a newer release exists. */
function s3sp_gh_inject_update( $transient ) {
	if ( ! is_object( $transient ) ) {
		return $transient;
	}
	$rel  = s3sp_gh_latest_release();
	$item = (object) array(
		'id'            => 'github.com/' . S3SP_GH_REPO,
		'slug'          => S3SP_SLUG,
		'plugin'        => S3SP_BASENAME,
		'new_version'   => S3SP_VERSION,
		'url'           => 'https://github.com/' . S3SP_GH_REPO,
		'package'       => '',
		'icons'         => array(),
		'banners'       => array(),
		'banners_rtl'   => array(),
		'requires_php'  => '7.4',
		'compatibility' => new stdClass(),
	);
	if ( $rel && version_compare( $rel['version'], S3SP_VERSION, '>' ) ) {
		$item->new_version = $rel['version'];
		$item->package     = $rel['package'];
		if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
			$transient->response = array();
		}
		$transient->response[ S3SP_BASENAME ] = $item;
		if ( isset( $transient->no_update[ S3SP_BASENAME ] ) ) {
			unset( $transient->no_update[ S3SP_BASENAME ] );
		}
	} else {
		if ( ! isset( $transient->no_update ) || ! is_array( $transient->no_update ) ) {
			$transient->no_update = array();
		}
		$transient->no_update[ S3SP_BASENAME ] = $item;
	}
	return $transient;
}
add_filter( 'pre_set_site_transient_update_plugins', 's3sp_gh_inject_update' );

/** The "View version x.y.z details" popup on the Plugins screen. */
function s3sp_gh_plugin_info( $result, $action, $args ) {
	if ( 'plugin_information' !== $action || ! is_object( $args ) || ! isset( $args->slug ) || S3SP_SLUG !== $args->slug ) {
		return $result;
	}
	$rel = s3sp_gh_latest_release();
	return (object) array(
		'name'          => 'S3E Subpage Modules',
		'slug'          => S3SP_SLUG,
		'version'       => $rel ? $rel['version'] : S3SP_VERSION,
		'author'        => 'Studio 3 Marketing',
		'homepage'      => 'https://github.com/' . S3SP_GH_REPO,
		'requires_php'  => '7.4',
		'download_link' => $rel ? $rel['package'] : '',
		'last_updated'  => $rel ? $rel['published'] : '',
		'sections'      => array(
			'description' => 'Reusable WPBakery modules (Salient theme) for service, treatment and pricing subpages.',
			'changelog'   => $rel && '' !== trim( $rel['notes'] ) ? nl2br( esc_html( $rel['notes'] ) ) : 'See the release notes on GitHub.',
		),
	);
}
add_filter( 'plugins_api', 's3sp_gh_plugin_info', 10, 3 );

/** "Check again" on Dashboard > Updates also forgets the cached GitHub answer. */
function s3sp_gh_force_check() {
	if ( isset( $_GET['force-check'] ) && current_user_can( 'update_plugins' ) ) {
		s3sp_gh_clear_cache();
	}
}
add_action( 'load-update-core.php', 's3sp_gh_force_check' );

/** After this plugin has been updated, drop the cached answer so the notice clears. */
function s3sp_gh_after_update( $upgrader, $options ) {
	if ( is_array( $options ) && isset( $options['type'], $options['plugins'] ) && 'plugin' === $options['type'] && in_array( S3SP_BASENAME, (array) $options['plugins'], true ) ) {
		s3sp_gh_clear_cache();
	}
}
add_action( 'upgrader_process_complete', 's3sp_gh_after_update', 10, 2 );

/** A "Check for updates" link on the Plugins screen row. */
function s3sp_gh_action_links( $links ) {
	$links[] = '<a href="' . esc_url( admin_url( 'update-core.php?force-check=1' ) ) . '">Check for updates</a>';
	return $links;
}
add_filter( 'plugin_action_links_' . S3SP_BASENAME, 's3sp_gh_action_links' );
