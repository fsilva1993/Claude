<?php
/**
 * Plugin Name: Tour Booking
 * Plugin URI:  https://github.com/fsilva1993/claude
 * Description: Plugin para reservar tours con gestión de disponibilidad, pagos y notificaciones.
 * Version:     1.0.0
 * Author:      Claude
 * Author URI:  https://claude.ai
 * License:     GPL-2.0+
 * Text Domain: tour-booking
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'TB_VERSION', '1.0.0' );
define( 'TB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TB_PLUGIN_FILE', __FILE__ );

require_once TB_PLUGIN_DIR . 'includes/class-tb-database.php';
require_once TB_PLUGIN_DIR . 'includes/class-tb-tour.php';
require_once TB_PLUGIN_DIR . 'includes/class-tb-booking.php';
require_once TB_PLUGIN_DIR . 'includes/class-tb-mailer.php';
require_once TB_PLUGIN_DIR . 'includes/class-tb-shortcodes.php';
require_once TB_PLUGIN_DIR . 'admin/class-tb-admin.php';

register_activation_hook( __FILE__, array( 'TB_Database', 'install' ) );
register_deactivation_hook( __FILE__, array( 'TB_Database', 'deactivate' ) );

function tb_init() {
    load_plugin_textdomain( 'tour-booking', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

    if ( is_admin() ) {
        new TB_Admin();
    }

    new TB_Shortcodes();
}
add_action( 'plugins_loaded', 'tb_init' );
