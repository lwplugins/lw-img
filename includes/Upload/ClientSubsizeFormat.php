<?php
/**
 * Keeps the browser's sub-size format in step with a swapped main file.
 *
 * @package LightweightPlugins\Img
 */

declare(strict_types=1);

namespace LightweightPlugins\Img\Upload;

defined( 'ABSPATH' ) || exit;

/**
 * WordPress 7.2's client-side uploader cuts the sub-sizes in the browser,
 * from the file the visitor picked, and converts them only to the
 * image_output_format of the REST attachment response. Core fills that field
 * only when the output differs from the attachment's own MIME type.
 *
 * When the upload interceptor swapped the uploaded PNG or JPEG for a WebP
 * (or AVIF) in the same request, the attachment is already WebP, core sends
 * nothing, and the browser would upload PNG sub-sizes next to a WebP main
 * file. This names the attachment's own format for exactly that attachment;
 * a file uploaded as WebP, or one the plugin did not convert, keeps core's
 * answer. The sub-size uploads themselves never reach the API
 * (SubsizeSideload).
 */
final class ClientSubsizeFormat {

	private const FORMATS = [ 'image/webp', 'image/avif' ];

	/**
	 * Main files the plugin swapped during this request.
	 *
	 * @var array<string, true>
	 */
	private static array $swapped = [];

	/**
	 * Hook the REST attachment response.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_filter( 'rest_prepare_attachment', [ self::class, 'filter_response' ], 10, 2 );
	}

	/**
	 * Record a main file the plugin has just swapped in.
	 *
	 * @param string $file Absolute path of the converted file.
	 * @return void
	 */
	public static function remember( string $file ): void {
		if ( '' !== $file ) {
			self::$swapped[ $file ] = true;
		}
	}

	/**
	 * Forget every recorded file (tests).
	 *
	 * @return void
	 */
	public static function reset(): void {
		self::$swapped = [];
	}

	/**
	 * Name the swapped file's format as the browser's sub-size format.
	 *
	 * @param mixed  $response REST response.
	 * @param object $post     Attachment post.
	 * @return mixed
	 */
	public static function filter_response( $response, $post ) {
		if ( empty( self::$swapped ) || ! is_object( $response ) || ! method_exists( $response, 'get_data' ) ) {
			return $response;
		}

		if ( ! function_exists( 'wp_is_client_side_media_processing_enabled' ) ) {
			return $response;
		}

		$data = $response->get_data();
		if ( ! is_array( $data ) || ! array_key_exists( 'image_output_format', $data ) || null !== $data['image_output_format'] ) {
			return $response;
		}

		$id   = isset( $post->ID ) ? (int) $post->ID : 0;
		$mime = (string) get_post_mime_type( $id );
		$file = (string) get_attached_file( $id );

		if ( ! in_array( $mime, self::FORMATS, true ) || ! isset( self::$swapped[ $file ] ) ) {
			return $response;
		}

		$data['image_output_format'] = $mime;
		$response->set_data( $data );

		return $response;
	}
}
