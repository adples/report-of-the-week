<?php
/**
 * Define the API integration class.
 *
 * @since      1.0.0
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/includes
 */

class Report_Of_The_Week_API {

	private $api_url = 'https://www.thereportoftheweekapi.com/api/v1/';
	private $api_key;

	public function __construct() {
		// Retrieve API key from options (or define it here directly for now)
		$this->api_key = get_option( 'report_of_the_week_api_key', '' );
	}

	/**
	 * Perform a GET request.
	 */
	public function get( $endpoint, $params = array() ) {
		$url = add_query_arg( $params, $this->api_url . ltrim( $endpoint, '/' ) );

		// $response = wp_remote_get(
		// $url,
		// array(
		// 'headers' => array(
		// 'Authorization' => 'Bearer ' . $this->api_key,
		// 'Accept'        => 'application/json',
		// ),
		// 'timeout' => 20,
		// )
		// );

		// $response = wp_remote_get( "https://api.example.com/reports?limit={$limit}&api_key={$api_key}" );
		// $response = wp_remote_get( 'https://thereportoftheweekapi.com/api/v1/reports/?category=Running%20On%20Empty&min_rating=8&max_rating=10' );
		$response = wp_remote_get(
			$url,
			array(
				'headers' => array(
					'Accept' => 'application/json',
				),
				'timeout' => 20,
			)
		);

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'api_error', $response->get_error_message() );
		}

		$body = wp_remote_retrieve_body( $response );
		return json_decode( $body, true );
	}

	/**
	 * Perform a POST request.
	 */
	public function post( $endpoint, $data = array() ) {
		$response = wp_remote_post(
			$this->api_url . ltrim( $endpoint, '/' ),
			array(
				'headers' => array(
					'Authorization' => 'Bearer ' . $this->api_key,
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode( $data ),
				'timeout' => 20,
			)
		);

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'api_error', $response->get_error_message() );
		}

		$body = wp_remote_retrieve_body( $response );
		return json_decode( $body, true );
	}

	public function get_reports( $endpoint, $data = array() ) {
		// $api_key = get_option( 'report_of_the_week_api_key', '' );

		// if ( empty( $api_key ) ) {
		// return array();
		// }

		$url      = add_query_arg( $params, $this->api_url . ltrim( $endpoint, '/' ) );
		$response = wp_remote_get(
			$url,
			array(
				'headers' => array(
					'Accept' => 'application/json',
				),
				'timeout' => 20,
			)
		);

		if ( is_wp_error( $response ) ) {
			return array();
		}

		$body = wp_remote_retrieve_body( $response );
		return json_decode( $body, true );
	}
}
