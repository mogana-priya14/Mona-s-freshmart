<?php
function monas_freshmart_setup() {
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'monas_freshmart_setup' );

function monas_freshmart_enqueue_styles() {
    wp_enqueue_style( 'monas-freshmart-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'monas_freshmart_enqueue_styles' );

/* =========================================================
   REAL WORDPRESS ACCOUNTS — Signup + Login
   Every "Sign Up" creates a real WordPress user (as a
   WooCommerce "Customer" if WooCommerce is active, or a
   normal Subscriber otherwise) and every "Login" checks the
   real WordPress username/password and sets a real WP login
   cookie. Both are visible in wp-admin under Users
   (and WooCommerce > Customers).
   ========================================================= */

function mona_handle_signup() {
    check_ajax_referer( 'mona_auth_nonce', 'nonce' );

    $full_name = isset( $_POST['fullName'] ) ? sanitize_text_field( wp_unslash( $_POST['fullName'] ) ) : '';
    $email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $mobile    = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
    $password  = isset( $_POST['password'] ) ? (string) $_POST['password'] : '';

    if ( ! $full_name || ! $email || ! $password ) {
        wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
    }
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }
    if ( email_exists( $email ) ) {
        wp_send_json_error( array( 'message' => 'An account with this email already exists. Please login instead.' ) );
    }
    if ( strlen( $password ) < 6 ) {
        wp_send_json_error( array( 'message' => 'Password must be at least 6 characters.' ) );
    }

    // Use a real username derived from the email (WordPress requires unique usernames).
    $username = sanitize_user( current( explode( '@', $email ) ), true );
    if ( username_exists( $username ) ) {
        $username .= wp_rand( 100, 999 );
    }

    if ( function_exists( 'wc_create_new_customer' ) ) {
        // Creates the user with the WooCommerce "customer" role so it also shows
        // up under WooCommerce > Customers, not just Users.
        $user_id = wc_create_new_customer( $email, $username, $password, array(
            'first_name' => $full_name,
        ) );
    } else {
        $user_id = wp_insert_user( array(
            'user_login' => $username,
            'user_email' => $email,
            'user_pass'  => $password,
            'first_name' => $full_name,
            'role'       => 'subscriber',
        ) );
    }

    if ( is_wp_error( $user_id ) ) {
        wp_send_json_error( array( 'message' => $user_id->get_error_message() ) );
    }

    // Store full name + mobile as user meta so it's visible on the user's profile.
    update_user_meta( $user_id, 'billing_first_name', $full_name );
    if ( $mobile ) {
        update_user_meta( $user_id, 'billing_phone', $mobile );
        update_user_meta( $user_id, 'mona_mobile', $mobile );
    }

    // Log the new user in immediately (real WordPress session/cookie).
    wp_set_current_user( $user_id );
    wp_set_auth_cookie( $user_id, true );

    wp_send_json_success( array( 'message' => 'Account created successfully.' ) );
}
add_action( 'wp_ajax_nopriv_mona_signup', 'mona_handle_signup' );
add_action( 'wp_ajax_mona_signup', 'mona_handle_signup' );

function mona_handle_login() {
    check_ajax_referer( 'mona_auth_nonce', 'nonce' );

    $email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $password = isset( $_POST['password'] ) ? (string) $_POST['password'] : '';
    $remember = ! empty( $_POST['remember'] );

    if ( ! $email || ! $password ) {
        wp_send_json_error( array( 'message' => 'Please enter your email and password.' ) );
    }

    $user = get_user_by( 'email', $email );
    if ( ! $user ) {
        wp_send_json_error( array( 'message' => 'No account found with this email.' ) );
    }

    $result = wp_authenticate( $user->user_login, $password );
    if ( is_wp_error( $result ) ) {
        wp_send_json_error( array( 'message' => 'Incorrect email or password.' ) );
    }

    wp_set_current_user( $result->ID );
    wp_set_auth_cookie( $result->ID, $remember );

    wp_send_json_success( array( 'message' => 'Logged in successfully.' ) );
}
add_action( 'wp_ajax_nopriv_mona_login', 'mona_handle_login' );
add_action( 'wp_ajax_mona_login', 'mona_handle_login' );