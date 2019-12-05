<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Fired during plugin deactivation
 *
 * @link       http://rextheme.com/
 * @since      1.0.0
 *
 * @package    Wpvr
 * @subpackage Wpvr/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Wpvr
 * @subpackage Wpvr/includes
 * @author     Rextheme <sakib@coderex.co>
 */
class Wpvr_Deactivator {


	// public function wpvr_pro_check_dependency(){
	//     add_action( 'admin_init', array( $this,'wpvr_pro_deactivate') );
	//     add_action( 'admin_notices', array($this,'wpvr_pro_admin_notice') );
	// }

	// public function wpvr_pro_deactivate() {
	//     deactivate_plugins( 'wpvr-pro/wpvr-pro.php' );
	// }
	// public function wpvr_pro_admin_notice() {
	//     echo '<div class="error"><p><strong>WP VR PRO</strong> has been <strong>deactivated</strong>. Please install and activate <b>WPVR</b> before activating this plugin.</p></div>';

	//     if ( isset( $_GET['activate'] ) ){
	//         unset( $_GET['activate'] );
	//     }
	// }

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		if(is_plugin_active( 'wpvr-pro/wpvr-pro.php' )){
			deactivate_plugins( 'wpvr-pro/wpvr-pro.php' );
			// deactivate_plugins( plugin_basename( __FILE__ ) );
			wp_die( __( 'WPVR Pro will auto deactivate for deactivating WPVR. <br><a href="' . admin_url( 'plugins.php' ) . '">&laquo; Return to Plugins and deactivate WPVR again please.</a>' ) );
		}
	}

}
