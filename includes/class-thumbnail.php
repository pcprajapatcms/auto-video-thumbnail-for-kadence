<?php
/**
 * Thumbnail fetcher for video platforms.
 *
 * @package Auto_Video_Thumbnail_For_Kadence
 * @since   1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Thumbnail retrieval class.
 *
 * Fetches thumbnail URLs for YouTube and Vimeo videos.
 *
 * @since 1.0.0
 */
class AVT_Thumbnail {

	/**
	 * Get thumbnail URL for a video.
	 *
	 * Returns the thumbnail URL for YouTube or Vimeo videos.
	 * YouTube thumbnails are retrieved directly via URL pattern.
	 * Vimeo thumbnails are fetched using the oEmbed API.
	 *
	 * @since 1.0.0
	 *
	 * @param array|false $video_data Array containing 'type' and 'id' keys, or false.
	 * @return string Thumbnail URL on success, empty string on failure.
	 */
	public static function get_thumbnail( $video_data ) {

		if ( ! $video_data ) {
			return '';
		}

		// YouTube thumbnail - use direct URL pattern.
		if ( 'youtube' === $video_data['type'] ) {
			return 'https://img.youtube.com/vi/' . $video_data['id'] . '/hqdefault.jpg';
		}

		// Vimeo thumbnail - fetch from oEmbed API.
		if ( 'vimeo' === $video_data['type'] ) {

			$response = wp_remote_get(
				'https://vimeo.com/api/oembed.json?url=https://vimeo.com/' . $video_data['id']
			);

			if ( is_wp_error( $response ) ) {
				return '';
			}

			$body = wp_remote_retrieve_body( $response );
			$json = json_decode( $body, true );

			if ( ! empty( $json['thumbnail_url'] ) ) {
				return esc_url_raw( $json['thumbnail_url'] );
			}
		}

		return '';
	}
}
