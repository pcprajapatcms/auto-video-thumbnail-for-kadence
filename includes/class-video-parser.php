<?php
/**
 * Video URL parser for extracting video platform and ID.
 *
 * @package Auto_Video_Thumbnail_For_Kadence
 * @since   1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Video parser class.
 *
 * Parses video URLs from YouTube and Vimeo to extract platform type and video ID.
 *
 * @since 1.0.0
 */
class AVT_Video_Parser {

	/**
	 * Extract video data from URL.
	 *
	 * Detects the video platform (YouTube or Vimeo) and extracts the video ID.
	 *
	 * @since 1.0.0
	 *
	 * @param string $url The video URL to parse.
	 * @return array|false Array with 'type' and 'id' keys on success, false on failure.
	 */
	public static function get_video_data( $url ) {

		if ( empty( $url ) ) {
			return false;
		}

		$data = array(
			'type' => '',
			'id'   => '',
		);

		// Match youtu.be short URLs (e.g., https://youtu.be/VIDEO_ID).
		if ( preg_match( '/youtu\.be\/([^\?\&]+)/', $url, $m ) ) {
			$data['type'] = 'youtube';
			$data['id']   = $m[1];

			// Match standard YouTube URLs (e.g., https://www.youtube.com/watch?v=VIDEO_ID).
		} elseif ( preg_match( '/youtube\.com.*v=([^\?\&]+)/', $url, $m ) ) {
			$data['type'] = 'youtube';
			$data['id']   = $m[1];

			// Match YouTube embed URLs (e.g., https://www.youtube.com/embed/VIDEO_ID).
		} elseif ( preg_match( '/youtube\.com\/embed\/([^\?\&]+)/', $url, $m ) ) {
			$data['type'] = 'youtube';
			$data['id']   = $m[1];

			// Match Vimeo URLs (e.g., https://vimeo.com/VIDEO_ID).
		} elseif ( preg_match( '/vimeo\.com\/([0-9]+)/', $url, $m ) ) {
			$data['type'] = 'vimeo';
			$data['id']   = $m[1];
		}

		return ! empty( $data['id'] ) ? $data : false;
	}
}
