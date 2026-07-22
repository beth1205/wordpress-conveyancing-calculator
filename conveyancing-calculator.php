<?php
/**
 * Plugin Name: Conveyancing Calculator
 * Plugin URI: https://github.com/beth1205/wordpress-conveyancing-calculator
 * Description: A comprehensive conveyancing cost calculator with email quote functionality
 * Version: 1.0.0
 * Author: Beth
 * Author URI: https://github.com/beth1205
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: conveyancing-calculator
 * Domain Path: /languages
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'CONVEYANCING_CALC_VERSION', '1.0.0' );
define( 'CONVEYANCING_CALC_PATH', plugin_dir_path( __FILE__ ) );
define( 'CONVEYANCING_CALC_URL', plugin_dir_url( __FILE__ ) );
define( 'CONVEYANCING_CALC_BASENAME', plugin_basename( __FILE__ ) );

// Include required files
require_once CONVEYANCING_CALC_PATH . 'includes/class-activator.php';
require_once CONVEYANCING_CALC_PATH . 'includes/class-deactivator.php';
require_once CONVEYANCING_CALC_PATH . 'includes/class-plugin.php';

// Register activation/deactivation hooks
register_activation_hook( __FILE__, array( 'Conveyancing_Calculator_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Conveyancing_Calculator_Deactivator', 'deactivate' ) );

// Initialize the plugin
function conveyancing_calculator_init() {
    return Conveyancing_Calculator_Plugin::instance();
}

add_action( 'plugins_loaded', 'conveyancing_calculator_init' );
