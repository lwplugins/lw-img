<?php
/**
 * Tests for the browser's sub-size format after a main-file swap.
 *
 * @package LightweightPlugins\Img
 */

declare(strict_types=1);

namespace LightweightPlugins\Img\Tests\Unit\Upload;

use Brain\Monkey\Functions;
use LightweightPlugins\Img\Tests\Unit\MonkeyTestCase;
use LightweightPlugins\Img\Upload\ClientSubsizeFormat;
use WP_REST_Response;

if ( ! class_exists( WP_REST_Response::class ) ) {
	require_once dirname( __DIR__, 2 ) . '/Stubs/WpRestResponse.php';
}

/**
 * WordPress 7.2 tells the browser the sub-size format only when it differs
 * from the attachment's own MIME type. After the plugin swapped an uploaded
 * PNG for a WebP, the attachment is already WebP, core sends nothing, and the
 * browser cuts the sub-sizes from the PNG it still holds — in PNG.
 */
final class ClientSubsizeFormatTest extends MonkeyTestCase {

	private const WEBP = '/var/www/wp-content/uploads/2026/12/proba.webp';

	protected function setUp(): void {
		parent::setUp();
		ClientSubsizeFormat::reset();
		Functions\when( 'wp_is_client_side_media_processing_enabled' )->justReturn( true );
	}

	private function post( string $mime, string $file ): object {
		$post     = new \stdClass();
		$post->ID = 42;
		Functions\when( 'get_post_mime_type' )->justReturn( $mime );
		Functions\when( 'get_attached_file' )->justReturn( $file );
		return $post;
	}

	public function test_asks_the_browser_for_webp_after_the_plugin_swapped_the_main_file(): void {
		ClientSubsizeFormat::remember( self::WEBP );
		$response = new WP_REST_Response( [ 'image_output_format' => null ] );

		ClientSubsizeFormat::filter_response( $response, $this->post( 'image/webp', self::WEBP ) );

		$this->assertSame( 'image/webp', $response->get_data()['image_output_format'] );
	}

	public function test_leaves_a_native_webp_upload_alone(): void {
		$response = new WP_REST_Response( [ 'image_output_format' => null ] );

		ClientSubsizeFormat::filter_response( $response, $this->post( 'image/webp', self::WEBP ) );

		$this->assertNull( $response->get_data()['image_output_format'] );
	}

	public function test_keeps_a_format_core_already_chose(): void {
		ClientSubsizeFormat::remember( self::WEBP );
		$response = new WP_REST_Response( [ 'image_output_format' => 'image/avif' ] );

		ClientSubsizeFormat::filter_response( $response, $this->post( 'image/webp', self::WEBP ) );

		$this->assertSame( 'image/avif', $response->get_data()['image_output_format'] );
	}

	public function test_does_not_add_the_field_when_it_was_not_requested(): void {
		ClientSubsizeFormat::remember( self::WEBP );
		$response = new WP_REST_Response( [ 'id' => 42 ] );

		ClientSubsizeFormat::filter_response( $response, $this->post( 'image/webp', self::WEBP ) );

		$this->assertArrayNotHasKey( 'image_output_format', $response->get_data() );
	}
}
