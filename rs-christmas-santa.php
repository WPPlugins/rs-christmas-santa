<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://therssoftware.com
 * @since             1.0.0
 * @package           Rs_Christmas_Santa
 *
 * @wordpress-plugin
 * Plugin Name:       Rs Christmas Santa
 * Plugin URI:        https://therssoftware.com
 * Description:       Celebrate the holiday season with Santa Pop-Up, festive Music, Snowfall, Christmas Lights, Cursor Trail, Flying Sleigh, Confetti, Countdown to Christmas, and Holiday Announcement Banner.
 * Version:           1.2.0
 * Author:            Khorshed Alam
 * Author URI:        https://therssoftware.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       rs-christmas-santa
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Plugin constants.
 *
 * @since 1.2.0
 */
define( 'RS_CHRISTMAS_SANTA_VERSION', '1.2.0' );
define( 'RS_CHRISTMAS_SANTA_DIR', plugin_dir_path( __FILE__ ) );
define( 'RS_CHRISTMAS_SANTA_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function rs_christmas_santa_activate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-rs-christmas-santa-activator.php';
	Rs_Christmas_Santa_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function rs_christmas_santa_deactivate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-rs-christmas-santa-deactivator.php';
	Rs_Christmas_Santa_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'rs_christmas_santa_activate' );
register_deactivation_hook( __FILE__, 'rs_christmas_santa_deactivate' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-rs-christmas-santa.php';

/**
 * Begins execution of the plugin.
 */
function rs_christmas_santa_runplugin() {
	$plugin = new Rs_Christmas_Santa();
	$plugin->run();
}
rs_christmas_santa_runplugin();
