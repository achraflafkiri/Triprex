<?php
// Exit if accessed directly
if (!defined('ABSPATH')) exit;


function triprex_child_enqueue_styles()
{

    // enqueue parent styles
    wp_enqueue_style('triprex-styles', get_template_directory_uri() . '/assets/css/style.css');
    wp_enqueue_style('triprex-default-styles', get_template_directory_uri() . '/style.css');

    // enqueue child styles
    wp_enqueue_style(
        'triprex-child-styles',get_stylesheet_directory_uri() . '/style.css', array('triprex-default-styles'), wp_get_theme()->get('Version')
    );

    // enqueue RTL styles
    if (is_rtl()) {
        wp_enqueue_style('triprex-child-rtl-styles',  get_template_directory_uri() . '/rtl.css', array('triprex-styles'), wp_get_theme()->get('Version'));
    }
}
add_action('wp_enqueue_scripts', 'triprex_child_enqueue_styles', 99);
