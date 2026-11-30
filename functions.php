<?php

/**
 * Market & Co. Child Theme
 * Built on Hello Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Child theme version
 */
define( 'MARKETCO_VERSION', '1.0.0' );

add_filter( 'wp_nav_menu_items', 'replace_menu_first_name_tag', 10, 2 );
function replace_menu_first_name_tag( $items, $args ) {
    if ( is_user_logged_in() && strpos( $items, '{FirstName}' ) !== false ) {
        $current_user = wp_get_current_user();
        $display_name = ! empty( $current_user->user_firstname ) ? $current_user->user_firstname : $current_user->display_name;
        $items = str_replace( '{FirstName}', esc_html( $display_name ), $items );
    }
    return $items;
}
// Redirect users to the login page after logout
add_filter( 'logout_redirect', 'custom_loginpress_logout_redirect', 999, 3 );
function custom_loginpress_logout_redirect( $redirect_to, $requested_redirect_to, $user ) {
    return home_url( '/login/' );
}


/**
 * Load theme functionality.
 */
require_once get_stylesheet_directory() . '/inc/enqueue.php';
