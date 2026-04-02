<?php
/**
 * Plugin Name: Auto Video Thumbnail for Kadence
 * Plugin URI:  https://cmsminds.com
 * Description: Fetch YouTube and Vimeo thumbnails automatically and inject into Kadence video poster for video popup block.
 * Version:     1.0.0
 * Author:      Dev PCPrajapat
 * Author URI:  https://cmsminds.com
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: auto-video-thumbnail-for-kadence
 * Domain Path: /languages
 *
 * @package Auto_Video_Thumbnail_For_Kadence
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'AVT_VERSION', '1.0.0' );
define( 'AVT_PATH', plugin_dir_path( __FILE__ ) );
define( 'AVT_URL', plugin_dir_url( __FILE__ ) );
define( 'AVT_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Load plugin textdomain for translations.
 *
 * @since 1.0.0
 */
function avt_load_textdomain() {
	load_plugin_textdomain(
		'auto-video-thumbnail-for-kadence',
		false,
		dirname( AVT_BASENAME ) . '/languages'
	);
}
add_action( 'plugins_loaded', 'avt_load_textdomain' );

// Load required files.
require_once AVT_PATH . 'includes/class-init.php';

/**
 * Initialize the plugin.
 *
 * @since 1.0.0
 */
function avt_run_plugin() {
	new AVT_Init();
}
add_action( 'plugins_loaded', 'avt_run_plugin' );
