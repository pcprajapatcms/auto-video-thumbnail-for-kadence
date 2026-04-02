<?php
/**
 * Main initialization class for Auto Video Thumbnail for Kadence.
 *
 * @package Auto_Video_Thumbnail_For_Kadence
 * @since   1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once AVT_PATH . 'includes/class-video-parser.php';
require_once AVT_PATH . 'includes/class-thumbnail.php';
require_once AVT_PATH . 'includes/class-kadence-replacer.php';

/**
 * Main plugin initialization class.
 *
 * Loads and initializes all plugin components.
 *
 * @since 1.0.0
 */
class AVT_Init {

	/**
	 * Constructor.
	 *
	 * Boots the plugin components and initializes the Kadence replacer.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		new AVT_Kadence_Replacer();
	}
}
