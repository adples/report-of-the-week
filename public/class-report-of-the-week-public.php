<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://adples.com
 * @since      1.0.0
 *
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/public
 * @author     Alec <adples.design@gmail.com>
 */
class Report_Of_The_Week_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * The API handler of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var     Report_Of_The_Week_API    $api    The API handler of the plugin.
	 */
	protected $api;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name       The name of the plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version, $api ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;
		$this->api         = $api;

		add_action( 'wp_ajax_row_fetch_reports', array( $this, 'ajax_fetch_reports' ) );
		add_action( 'wp_ajax_nopriv_row_fetch_reports', array( $this, 'ajax_fetch_reports' ) );
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Report_Of_The_Week_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Report_Of_The_Week_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class. space-y-10
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/dist/styles.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Report_Of_The_Week_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Report_Of_The_Week_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script(
			$this->plugin_name,
			plugin_dir_url( __FILE__ ) . 'js/report-of-the-week-public.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		wp_enqueue_script(
			'alpinejs',
			'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js',
			array(),
			null,
			true
		);

		wp_localize_script(
			$this->plugin_name,
			'ReportOfTheWeek',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'row_nonce' ),
			),
		);
	}

	public function my_plugin_register_shortcode() {
		add_shortcode( 'report_of_the_week', array( $this, 'render_report_shortcode' ) );
		add_shortcode( 'report_of_the_week_ajax', array( $this, 'render_report_shortcode_ajax' ) );
		add_shortcode( 'report_of_the_week_alpine', array( $this, 'render_report_shortcode_alpine' ) );
	}

	public function render_report_shortcode( $atts = array(), $content = null ) {
		// Shortcode attributes
		$atts = shortcode_atts(
			array(
				'limit' => 3,
			),
			$atts,
			'report_of_the_week'
		);

		// Fetch data from API
		// $data = $this->api->get_reports( $atts['limit'] ); // Example API method
		$data = $this->api->get(
			'reports/',
			array(
				'category'   => rawurlencode( 'Energy Crisis' ),
				'min_rating' => 5,
			)
		);

		if ( empty( $data ) ) {
			return '<p>No reports available at the moment.</p>';
		}

		$limited_reports = array_slice( $data['reports'], 0, intval( $atts['limit'] ) );

		// Build HTML output
		$output = '<ul class="report-of-the-week-list">';
		foreach ( $limited_reports as $report ) {
			$output .= '<li>';
			$output .= '<strong>' . esc_html( $report['product'] ) . '</strong>';
			$output .= '<p>' . esc_html( $report['manufacturer'] ) . '</p>';
			$output .= '<p>' . esc_html( $report['rating'] ) . '</p>';
			$output .= '</li>';
		}
		$output .= '</ul>';

		// ob_start();
		// var_dump($data);
		// $dump = ob_get_clean();
		// $output = '<pre>' . $dump . '</pre>';

		return $output;
	}

	public function render_report_shortcode_ajax( $atts = array(), $content = null ) {

		$atts = shortcode_atts( array( 'limit' => 5 ), $atts, 'report_of_the_week_ajax' );

		$categories         = array( 'Running On Empty', 'Energy Crisis', 'Drink Review', 'Music Review', 'Travel Review', 'Other' );
		$default_category   = $categories[0];
		$default_min_rating = 8;
		$limit              = intval( $atts['limit'] );

		$data = $this->api->get(
			'reports/',
			array(
				'category'   => rawurlencode( $default_category ),
				'min_rating' => $default_min_rating,
			)
		);

		$reports = ! empty( $data['reports'] ) ? array_slice( $data['reports'], 0, $limit ) : array();

		ob_start();
		include plugin_dir_path( __FILE__ ) . 'partials/report-of-the-week-public-display.php';
		return ob_get_clean();
	}

	public function ajax_fetch_reports() {
		check_ajax_referer( 'row_nonce', 'nonce' );

		$category  = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';
		$limit     = isset( $_POST['limit'] ) ? intval( $_POST['limit'] ) : 5;
		$minRating = isset( $_POST['minRating'] ) ? floatval( $_POST['minRating'] ) : 0;

		$data = $this->api->get(
			'reports/',
			array(
				'category'   => rawurlencode( $category ),
				'min_rating' => $minRating,
			)
		);

		$limited_reports = array_slice( $data['reports'], 0, intval( $limit ) );

		if ( empty( $data ) ) {
			wp_send_json_error();
		} else {
			$html = $this->generate_html( $limited_reports );
			wp_send_json_success( $html );
		}
	}


	// Helper function to generate HTML
	private function generate_html( $data ) {
		// $output = '<ul class="report-of-the-week-list">';
		// foreach ( $data as $report ) {
		// $output .= '<li>';
		// $output .= '<strong>' . esc_html( $report['product'] ) . '</strong>';
		// $output .= '<p>' . esc_html( $report['manufacturer'] ) . '</p>';
		// $output .= '<p>' . esc_html( $report['rating'] ) . '</p>';
		// $output .= '</li>';
		// }
		// $output .= '</ul>';
		// return $output;
		$output = '<div class="md:flex-wrap! md:flex!">';

		foreach ( $data as $report ) {
			ob_start();
			include plugin_dir_path( __FILE__ ) . 'partials/report-of-the-week-public-display-data.php';
			$output .= ob_get_clean(); // ← store the result
		}
		$output .= '</div>';
		return $output; // ← return the final HTML string
	}
}
