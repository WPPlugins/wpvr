<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              http://rextheme.com/
 * @since             1.0.0
 * @package           Wpvr
 *
 * @wordpress-plugin
 * Plugin Name:       WP VR
 * Plugin URI:        https://rextheme.com/wp-vr-360-panorama-and-virtual-tour-creator-for-wordpress/
 * Description:       WP VR - 360 Panorama and virtual tour creator for WordPress is a customized panaroma & virtual builder tool for WordPress Website.
 * Version:           1.0.2
 * Author:            Rextheme
 * Author URI:        http://rextheme.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       wpvr
 * Domain Path:       /languages
 */
// If this file is called directly, abort.
if ( !defined( 'WPINC' ) ) {
    die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'WPVR', '1.0.0' );
define( "WPVR_PLUGIN_DIR_URL", plugin_dir_url( __FILE__ ) );
/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-wpvr-activator.php
 */
function activate_wpvr()
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpvr-activator.php';
    Wpvr_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-wpvr-deactivator.php
 */
function deactivate_wpvr()
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpvr-deactivator.php';
    Wpvr_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_wpvr' );
register_deactivation_hook( __FILE__, 'deactivate_wpvr' );
/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */

require plugin_dir_path( __FILE__ ) . 'includes/class-wpvr.php';
/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_wpvr()
{
    $plugin = new Wpvr();
    $plugin->run();
}

run_wpvr();
/**
 * array information checker
 */
function wpvr_in_array_r( $needle, $haystack, $strict = false )
{
    foreach ( $haystack as $item ) {
        if ( (( $strict ? $item === $needle : $item == $needle )) || is_array( $item ) && wpvr_in_array_r( $needle, $item, $strict ) ) {
            return true;
        }
    }
    return false;
}

function wpvr_activation_redirect( $plugin )
{

    if ( $plugin == plugin_basename( __FILE__ ) ) {
        exit( wp_redirect( admin_url( 'admin.php?page=wpvr' ) ) );
    }
}

add_action( 'activated_plugin', 'wpvr_activation_redirect' );

register_activation_hook( __FILE__, 'fx_admin_notice_example_activation_hook' );

function fx_admin_notice_example_activation_hook() {
    set_transient( 'wpvr-admin-notice-example', true, 5 );
}
set_transient( 'wpvr-admin-notice-example', true, 5 );
add_action( 'admin_notices', 'wpvr_admin_notice_example_notice' );
function wpvr_admin_notice_example_notice(){

    if( get_transient( 'wpvr-admin-notice-example' ) ){
        $screen = get_current_screen();

        if ($screen->id=="toplevel_page_wpvr") {
           ?>
        <div class="notice notice-warning ">
            <p>WPVR : Some users are having issues with Gutenberg and WordPress 5.0.2 . Please use <a href="https://wordpress.org/plugins/classic-editor/" target="blank">Classic editor</a>.</p>
        </div>
        <?php  
        }
       
        delete_transient( 'wpvr-admin-notice-example' );
    }
}

/**
 * Initialize the plugin tracker
 *
 * @return void
 */
function appsero_init_tracker_wpvr() {
 
    if ( ! class_exists( 'AppSero\Insights' ) ) {
        require_once __DIR__ . '/insights.php';
    }
    $insights = new AppSero\Insights( 'cab9761e-b067-4824-9c71-042df5d58598', 'WP VR', __FILE__);
    $insights->optin();
    $insights->init_plugin();
    
}
 
add_action( 'init', 'appsero_init_tracker_wpvr' );




add_action( 'init', 'wpvr_load_plugin_textdomain' );


function wpvr_load_plugin_textdomain() {
    $domain = 'wpvr';
    $mo_file = WP_LANG_DIR . '/' . $domain . '/' . $domain . '-' . get_locale() . '.mo';

    load_textdomain( $domain, $mo_file ); 
    load_plugin_textdomain( $domain, false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' ); 
}











