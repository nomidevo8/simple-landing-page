<?php
/**
 * Plugin Name:       Simple Landing Page Shortcode
 * Description:       Adds [landing_page] shortcode with custom CSS & JS. Compatible with WordPress 4+
 * Version:           1.0.0
 * Author:            Servtech Global
 * Text Domain:       simple-landing-page
 * License:           GPL v2 or later
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define plugin directory constant
define('SLP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SLP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SLP_PLUGIN_VERSION', time());

// 1. Register and enqueue CSS + JS (only when shortcode is used)
function slp_enqueue_assets() {
    global $post;
    if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'landing_page')) {

        // CSS
        if (!wp_style_is('slp-landing-style', 'enqueued')) {
            wp_enqueue_style(
                'slp-landing-style',
                SLP_PLUGIN_URL . 'assets/css/landing-style.css',
                array(),
                SLP_PLUGIN_VERSION
            );
        }

        // JS - legacy jQuery safe
        if (!wp_script_is('slp-landing-script', 'enqueued')) {
            wp_enqueue_script(
                'slp-landing-script',
                SLP_PLUGIN_URL . 'assets/js/landing-script.js',
                array('jquery'), // works with jQuery 1.12.x
                SLP_PLUGIN_VERSION,
                true
            );
        }
    }
}
add_action('wp_enqueue_scripts', 'slp_enqueue_assets');

// 2. Register the shortcode
function slp_landing_page_shortcode($atts = array(), $content = null)
{

    // Allow attributes (optional)
    $atts = shortcode_atts(array(
        'class' => 'custom-landing-page'
    ), $atts, 'landing_page');

    // Expose variables to the template
    $slp_atts = $atts;
    $slp_content = $content;

    // Start output buffering so we return the HTML
    ob_start();

    $template = SLP_PLUGIN_DIR . 'templates/landing-page-template.php';
    if (file_exists($template)) {
        include $template;
    } else {
        echo '<div class="slp-error">Landing page template not found.</div>';
    }

    return ob_get_clean();
}
add_shortcode('landing_page', 'slp_landing_page_shortcode');