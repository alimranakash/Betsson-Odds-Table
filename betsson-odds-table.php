<?php
/**
 * Plugin Name: Betsson Odds Table
 * Description: Displays football odds from the Betsson Affiliate API with affiliate links and a date picker.
 * Version: 1.01
 * Author: Akash
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BETSSON_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'BETSSON_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Load functions.php
require_once BETSSON_PLUGIN_PATH . 'inc/functions.php';

require_once BETSSON_PLUGIN_PATH . 'admin/class-betsson-admin.php';
require_once BETSSON_PLUGIN_PATH . 'includes/class-betsson-api.php';
require_once BETSSON_PLUGIN_PATH . 'includes/class-betsson-shortcode.php';

add_action('plugins_loaded', function() {
    new Betsson_Admin();
    new Betsson_Shortcode();
});

