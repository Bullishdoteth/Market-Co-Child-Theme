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
 * Custom Account Creation via Elementor Pro Form
 */
add_action( 'elementor_pro/forms/new_record', 'custom_elementor_wc_registration', 10, 2 );
function custom_elementor_wc_registration( $record, $handler ) {
    if ( 'wc_elementor_register' !== $record->get_form_settings( 'form_id' ) ) {
        return;
    }

    $raw_fields = $record->get( 'fields' );
    $fields     = [];
    foreach ( $raw_fields as $id => $field ) {
        $fields[ $id ] = $field['value'];
    }

    $first_name = sanitize_text_field( $fields['first_name'] ?? '' );
    $last_name  = sanitize_text_field( $fields['last_name'] ?? '' );
    $email      = sanitize_email( $fields['email'] ?? '' );
    $phone      = sanitize_text_field( $fields['billing_phone'] ?? '' );
    $password   = $fields['password'] ?? '';

    // Create WooCommerce customer & trigger WooCommerce's New Account email
    $customer_id = wc_create_new_customer( $email, '', $password, array(
        'first_name' => $first_name,
        'last_name'  => $last_name,
    ) );

    if ( is_wp_error( $customer_id ) ) {
        $handler->add_error_message( $customer_id->get_error_message() );
        return;
    }

    // Save billing names & phone number to WooCommerce profile
    update_user_meta( $customer_id, 'billing_first_name', $first_name );
    update_user_meta( $customer_id, 'billing_last_name', $last_name );
    if ( ! empty( $phone ) ) {
        update_user_meta( $customer_id, 'billing_phone', $phone );
    }

    // Log the user in immediately
    wc_set_customer_auth_cookie( $customer_id );
}


/**
 * Load theme functionality.
 */
require_once get_stylesheet_directory() . '/inc/enqueue.php';
