<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://adples.com
 * @since      1.0.0
 *
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/admin
 * @author     Alec <adples.design@gmail.com>
 */
class Report_Of_The_Week_Admin {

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
	 * @param      string $plugin_name       The name of this plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version, $api ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;
		$this->api         = $api;
	}

	/**
	 * Register the stylesheets for the admin area.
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
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/report-of-the-week-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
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

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/report-of-the-week-admin.js', array( 'jquery' ), $this->version, false );
	}

	public function add_plugin_admin_menu() {
		add_menu_page(
			__( 'Report of the Week', 'report-of-the-week' ),
			__( 'Report of the Week', 'report-of-the-week' ),
			'manage_options',
			'report-of-the-week',
			array( $this, 'display_settings_page' ),
			'dashicons-chart-line',
			65
		);
	}

	public function register_settings() {
		register_setting( 'report_of_the_week_options', 'report_of_the_week_api_key' );

		add_settings_section(
			'report_of_the_week_api_section',
			__( 'API Configuration', 'report-of-the-week' ),
			function () {
				echo '<p>Enter your API credentials below.</p>';
			},
			'report-of-the-week'
		);

		add_settings_field(
			'report_of_the_week_api_key',
			__( 'API Key', 'report-of-the-week' ),
			array( $this, 'render_api_key_field' ),
			'report-of-the-week',
			'report_of_the_week_api_section'
		);
	}

	public function render_api_key_field() {
		$api_key = get_option( 'report_of_the_week_api_key', '' );
		echo '<input type="text" id="report_of_the_week_api_key" name="report_of_the_week_api_key" value="' . esc_attr( $api_key ) . '" class="regular-text">';
	}

	public function display_settings_page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'report_of_the_week_options' );
				do_settings_sections( 'report-of-the-week' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
