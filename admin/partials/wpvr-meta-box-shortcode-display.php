<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       http://rextheme.com/
 * @since      1.0.0
 *
 * @package    Wpvr
 * @subpackage Wpvr/admin/partials
 */
?>

<?php 
    $post = get_post();
    $id = $post->ID;
    $slug = $post->post_name;
?>

<p><?php echo __('To use this Wpvr item in your posts or pages use the following shortcode(won\'t work untill you publish this post):', 'wpvr'); ?></p>
<p><code>[wpvr id="<?php echo $id; ?>"]</code><?php ($slug ? 'or' : '') ?></p>
