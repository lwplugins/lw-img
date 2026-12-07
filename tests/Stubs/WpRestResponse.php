<?php
/**
 * Minimal WP_REST_Response double for unit tests (core REST is not loaded).
 *
 * @package LightweightPlugins\Img
 */

declare(strict_types=1);

// phpcs:ignoreFile -- test double mirroring the core class name.

class WP_REST_Response {

	/**
	 * Response data.
	 *
	 * @var mixed
	 */
	private $data;

	/**
	 * @param mixed $data Response data.
	 */
	public function __construct( $data = null ) {
		$this->data = $data;
	}

	/**
	 * @return mixed
	 */
	public function get_data() {
		return $this->data;
	}

	/**
	 * @param mixed $data Response data.
	 */
	public function set_data( $data ): void {
		$this->data = $data;
	}
}
