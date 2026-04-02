<?php
/**
 * Kadence video thumbnail replacer.
 *
 * @package Auto_Video_Thumbnail_For_Kadence
 * @since   1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kadence video thumbnail replacement class.
 *
 * Hooks into WordPress content filter to automatically inject video thumbnails
 * into Kadence video popup blocks.
 *
 * @since 1.0.0
 */
class AVT_Kadence_Replacer {

	/**
	 * Constructor.
	 *
	 * Hooks into WordPress content filter.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_filter( 'the_content', array( $this, 'replace_thumbnail' ), 20 );
		add_filter( 'ktp_the_content', array( $this, 'replace_thumbnail' ), 20 );
	}

	/**
	 * Replace Kadence Video Poster Thumbnail For Multiple Videos.
	 *
	 * Finds ALL Kadence video popup blocks, extracts each video URL,
	 * generates thumbnail, and injects it into the corresponding img src.
	 *
	 * @since 1.0.0
	 *
	 * @param string $content The post content.
	 * @return string Modified content.
	 */
	public function replace_thumbnail( $content ) {

		if ( strpos( $content, 'kadence-video-popup-link' ) === false ) {
			return $content;
		}

		$pattern = '/<div class="kadence-video-intrinsic.*?<\/div><\/div>/s';

		$content = preg_replace_callback(
			$pattern,
			function ( $matches ) {

				$block = $matches[0];

				/**
				 * Extract video URL from current block.
				 */
				if ( ! preg_match( '/href="([^"]*(youtube|vimeo)[^"]*)"/', $block, $url_match ) ) {
					return $block;
				}

				$video_url  = $url_match[1];
				$video_data = AVT_Video_Parser::get_video_data( $video_url );
				$thumbnail  = AVT_Thumbnail::get_thumbnail( $video_data );

				if ( empty( $thumbnail ) ) {
					return $block;
				}

				/**
				 * Replace empty img src inside THIS block only.
				 */
				if ( strpos( $block, 'src=""' ) !== false ) {
					$block = preg_replace(
						'/<img([^>]*?)src=""/',
						'<img$1src="' . esc_url( $thumbnail ) . '"',
						$block
					);
				} elseif ( strpos( $block, '<img' ) === false ) {
					/**
					 * If no img tag exists, inject one after the intrinsic div opening.
					 */
					$img_tag = '<img src="' . esc_url( $thumbnail ) . '" alt="" class="kadence-video-poster">';
					$block   = preg_replace(
						'/(<div class="kadence-video-intrinsic[^>]*>)/',
						'$1' . $img_tag,
						$block,
						1
					);
				}

				return $block;
			},
			$content
		);

		return $content;
	}
}
