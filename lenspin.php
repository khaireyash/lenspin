<?php
/**
 * Plugin Name: LensPin — Before/After Slider & Image Hotspots
 * Plugin URI:  https://yashk.design/lenspin
 * Description: Ultra-lightweight, zero-jQuery Before/After image comparison slider and interactive image hotspots with visual pin-dropper, Gutenberg block, and shortcode support.
 * Version:     1.0.0
 * Author:      YashK.Design
 * Author URI:  https://yashk.design
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: lenspin
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'LENSPIN_VERSION', '1.0.0' );
define( 'LENSPIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'LENSPIN_URL', plugin_dir_url( __FILE__ ) );

require_once LENSPIN_PATH . 'includes/class-lenspin-admin.php';
require_once LENSPIN_PATH . 'includes/class-lenspin-render.php';

class LensPin_Plugin {

    public function __construct() {
        new LensPin_Admin();
        new LensPin_Render();

        add_action( 'init', array( $this, 'register_post_type' ) );
        add_action( 'init', array( $this, 'register_block' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );
        add_filter( 'plugin_row_meta', array( $this, 'add_plugin_row_meta' ), 10, 2 );
    }

    public function register_post_type() {
        register_post_type( 'lenspin_item', array(
            'labels' => array(
                'name'               => __( 'LensPin', 'lenspin' ),
                'singular_name'      => __( 'LensPin Visual', 'lenspin' ),
                'add_new'            => __( 'Add New Visual', 'lenspin' ),
                'add_new_item'       => __( 'Add New Before/After or Hotspot', 'lenspin' ),
                'edit_item'          => __( 'Edit LensPin Visual', 'lenspin' ),
                'new_item'           => __( 'New LensPin Visual', 'lenspin' ),
                'view_item'          => __( 'View Visual', 'lenspin' ),
                'search_items'       => __( 'Search Visuals', 'lenspin' ),
                'not_found'          => __( 'No visuals found.', 'lenspin' ),
                'menu_name'          => __( 'LensPin', 'lenspin' ),
            ),
            'public'          => false,
            'show_ui'         => true,
            'show_in_menu'    => true,
            'show_in_rest'    => true,
            'menu_icon'       => 'dashicons-image-flip-horizontal',
            'menu_position'   => 26,
            'supports'        => array( 'title' ),
            'capability_type' => 'post',
        ) );
    }

    public function register_frontend_assets() {
        wp_register_style(
            'lenspin-frontend',
            LENSPIN_URL . 'assets/css/lenspin-frontend.css',
            array(),
            LENSPIN_VERSION
        );

        wp_register_script(
            'lenspin-frontend',
            LENSPIN_URL . 'assets/js/lenspin-frontend.js',
            array(),
            LENSPIN_VERSION,
            true
        );
    }

    public function register_block() {
        if ( ! function_exists( 'register_block_type' ) ) {
            return;
        }

        wp_register_script(
            'lenspin-block',
            LENSPIN_URL . 'assets/js/lenspin-block.js',
            array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data', 'wp-server-side-render' ),
            LENSPIN_VERSION,
            true
        );

        register_block_type( 'lenspin/visual', array(
            'editor_script'   => 'lenspin-block',
            'editor_style'    => 'lenspin-frontend',
            'style'           => 'lenspin-frontend',
            'render_callback' => array( 'LensPin_Render', 'render_block' ),
            'attributes'      => array(
                'id' => array(
                    'type'    => 'number',
                    'default' => 0,
                ),
            ),
        ) );
    }

    public function add_plugin_row_meta( $links, $file ) {
        if ( plugin_basename( __FILE__ ) !== $file ) {
            return $links;
        }
        $links[] = '<a href="https://yashk.design/lenspin" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Plugin Page', 'lenspin' ) . '</a>';
        $links[] = '<a href="https://paypal.me/yash2k" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Support via PayPal', 'lenspin' ) . '</a>';
        $links[] = '<a href="https://wa.me/919552200427" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Design Inquiries (WhatsApp)', 'lenspin' ) . '</a>';
        return $links;
    }
}

new LensPin_Plugin();
