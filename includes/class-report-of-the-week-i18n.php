<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://adples.com
 * @since      1.0.0
 *
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/includes
 * @author     Alec <adples.design@gmail.com>
 */
class Report_Of_The_Week_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'report-of-the-week',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
