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
// 1. Handle WooCommerce Registration via Elementor Pro Form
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

    if ( empty( $email ) || empty( $password ) ) {
        $handler->add_error_message( 'Form configuration error: Ensure Email and Password Field IDs are set to "email" and "password".' );
        return;
    }

    // Generate clean username from email
    $username = wc_create_new_customer_username( $email, array(
        'first_name' => $first_name,
        'last_name'  => $last_name,
    ) );

    // Create WooCommerce customer & send WooCommerce New Account email
    $customer_id = wc_create_new_customer( $email, $username, $password, array(
        'first_name' => $first_name,
        'last_name'  => $last_name,
    ) );

    if ( is_wp_error( $customer_id ) ) {
        $handler->add_error_message( $customer_id->get_error_message() );
        return;
    }

    // Save WooCommerce billing profile details
    update_user_meta( $customer_id, 'billing_first_name', $first_name );
    update_user_meta( $customer_id, 'billing_last_name', $last_name );
    if ( ! empty( $phone ) ) {
        update_user_meta( $customer_id, 'billing_phone', $phone );
    }

    // Log the user in immediately
    wc_set_customer_auth_cookie( $customer_id, true );
}

// 2. Add Show/Hide Password Eye Icon to Elementor Login & Register Forms
add_action( 'wp_footer', 'elementor_password_visibility_toggle' );
function elementor_password_visibility_toggle() {
    ?>
    <style>
        .el-pw-wrapper { position: relative; width: 100%; display: flex; align-items: center; }
        .el-pw-wrapper input { padding-right: 42px !important; width: 100%; }
        .el-pw-toggle {
            position: absolute;
            right: 12px;
            background: none !important;
            border: none !important;
            padding: 0 !important;
            cursor: pointer;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none !important;
        }
        .el-pw-toggle:hover { color: #111827; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pwInputs = document.querySelectorAll('.elementor-form input[type="password"], .elementor-login input[type="password"]');
            const eyeOpen = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
            const eyeClosed = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

            pwInputs.forEach(function(input) {
                if (input.parentElement.classList.contains('el-pw-wrapper')) return;

                const wrapper = document.createElement('div');
                wrapper.className = 'el-pw-wrapper';
                input.parentNode.insertBefore(wrapper, input);
                wrapper.appendChild(input);

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'el-pw-toggle';
                btn.setAttribute('aria-label', 'Toggle password visibility');
                btn.innerHTML = eyeOpen;

                btn.addEventListener('click', function() {
                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    btn.innerHTML = isHidden ? eyeClosed : eyeOpen;
                });

                wrapper.appendChild(btn);
            });
        });
    </script>
    <?php
}



/**
 * Load theme functionality.
 */
require_once get_stylesheet_directory() . '/inc/enqueue.php';
