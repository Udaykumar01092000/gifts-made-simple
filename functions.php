<?php

use Roots\Acorn\Application;

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die(__('Error locating autoloader. Please run <code>composer install</code>.', 'sage'));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

Application::configure()
    ->withProviders([
        App\Providers\ThemeServiceProvider::class,
    ])
    ->boot();

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['setup', 'filters'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                /* translators: %s is replaced with the relative file path */
                sprintf(__('Error locating <code>%s</code> for inclusion.', 'sage'), $file)
            );
        }
    });


// remove if cart not works : 


add_action('wp_ajax_gms_remove_cart_item', 'gms_remove_cart_item');
add_action('wp_ajax_nopriv_gms_remove_cart_item', 'gms_remove_cart_item');

function gms_remove_cart_item(): void
{
    check_ajax_referer('gms_cart_nonce', 'nonce');

    if (!WC()->cart) {
        wp_send_json_error([
            'message' => 'Cart is unavailable.',
        ]);
    }

    $cart_item_key = isset($_POST['cart_item_key']) ? wc_clean(wp_unslash($_POST['cart_item_key'])) : '';

    if (!$cart_item_key) {
        wp_send_json_error([
            'message' => 'Invalid cart item key.',
        ]);
    }

    $cart = WC()->cart->get_cart();

    if (!isset($cart[$cart_item_key])) {
        wp_send_json_error([
            'message' => 'Product not found in cart.',
        ]);
    }

    WC()->cart->remove_cart_item($cart_item_key);
    WC()->cart->calculate_totals();
    WC()->cart->maybe_set_cart_cookies();
    
    if (isset(WC()->session) && method_exists(WC()->session, 'save_data')) {
        WC()->session->save_data();
    }

    wp_send_json_success([
        'cart_count' => count(WC()->cart->get_cart()),
        'cart_total' => WC()->cart->get_total(),
    ]);
}

add_action('wp_ajax_gms_clear_cart', 'gms_clear_cart');
add_action('wp_ajax_nopriv_gms_clear_cart', 'gms_clear_cart');

function gms_clear_cart(): void
{
    check_ajax_referer('gms_cart_nonce', 'nonce');

    if (!WC()->cart) {
        wp_send_json_error(['message' => 'Cart is unavailable.']);
    }

    WC()->cart->empty_cart();
    wp_send_json_success();
}

require_once get_template_directory() . '/inc/reviews-dashboard.php';

// Configure SMTP for wp_mail directly in code
add_action('phpmailer_init', 'gms_custom_smtp_setup');
function gms_custom_smtp_setup($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host       = 'smtp.gmail.com';
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = 587; // 587 for TLS, 465 for SSL
    $phpmailer->SMTPSecure = 'tls';
    
    // YOUR GMAIL CREDENTIALS
    $phpmailer->Username   = 'udaykumar.77348@gmail.com'; // Your Gmail address
    $phpmailer->Password   = 'jkcgbaipvkewoikx'; // Your 16-digit Gmail App Password (no spaces)
    
    // Set the From address (Gmail requires this to match the authenticated username)
    $phpmailer->From       = 'udaykumar.77348@gmail.com';
    $phpmailer->FromName   = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
}

// Contact Form Processing
add_action('wp_ajax_gms_contact_form', 'gms_contact_form_handler');
add_action('wp_ajax_nopriv_gms_contact_form', 'gms_contact_form_handler');

function gms_contact_form_handler(): void
{
    check_ajax_referer('gms_contact_nonce', 'nonce');

    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(['message' => 'Please fill out all required fields.']);
    }

    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Please provide a valid email address.']);
    }

    $to = 'udaykumar.77348@gmail.com';
    $subject = 'New Contact Form Enquiry from ' . $name;
    $body = "You have received a new message from the contact form.\n\nName: $name\nEmail: $email\n\nMessage:\n$message\n";
    
    $site_name = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
    $admin_email = get_option('admin_email');

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    ];

    if (wp_mail($to, $subject, $body, $headers)) {
        wp_send_json_success(['message' => 'Thank you! Your message has been sent successfully.']);
    } else {
        wp_send_json_error(['message' => 'Failed to send the message. Please try again later.']);
    }
}

add_filter('loop_shop_per_page', function ($cols) {
    return 8;
}, 20);

function gms_get_account_url(): string
{
    return home_url('/my-account/');
}

// Output JS variables for auth AJAX calls
add_action('wp_head', function () {
    $auth_vars = [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('gms_auth_nonce'),
        'account_url' => gms_get_account_url(),
    ];

    printf(
        '<script>window.gms_auth_vars = %s;</script>',
        wp_json_encode($auth_vars)
    );
});

add_action('template_redirect', function (): void {
    if (! function_exists('is_account_page') || ! is_account_page() || ! is_page('my-account')) {
        return;
    }

    if (! function_exists('WC') || ! WC()->query) {
        return;
    }

    foreach (WC()->query->get_query_vars() as $endpoint => $query_var) {
        if (get_query_var($endpoint)) {
            wp_safe_redirect(gms_get_account_url());
            exit;
        }
    }
});

add_action('wp_ajax_gms_check_login_status', 'gms_ajax_check_login_status');
add_action('wp_ajax_nopriv_gms_check_login_status', 'gms_ajax_check_login_status');

function gms_ajax_check_login_status(): void
{
    check_ajax_referer('gms_auth_nonce', 'nonce');

    wp_send_json_success([
        'logged_in' => is_user_logged_in(),
    ]);
}

function gms_send_user_otp(WP_User $user, string $context = 'login')
{
    $context = 'signup' === $context ? 'signup' : 'login';
    $otp = sprintf('%06d', wp_rand(0, 999999));
    $expires_in = 5 * MINUTE_IN_SECONDS;
    $expires = time() + $expires_in;
    $token = wp_generate_password(32, false);

    update_user_meta($user->ID, '_gms_2fa_otp', $otp);
    update_user_meta($user->ID, '_gms_2fa_otp_expires', $expires);
    update_user_meta($user->ID, '_gms_2fa_token', $token);
    update_user_meta($user->ID, '_gms_2fa_context', $context);

    $site_name = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
    $display_name = $user->display_name ?: $user->user_login;
    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    if ('signup' === $context) {
        $subject = "Your Signup OTP - {$site_name}";
        $body = "Hello {$display_name},\n\nYour 6-digit One-Time Password (OTP) to complete your sign up is: {$otp}\n\nThis OTP will expire in 5 minutes.\n\nIf you did not request this, please ignore this email.";
        $message = 'An OTP has been sent to your email to complete sign up.';
    } else {
        $subject = "Your Login OTP - {$site_name}";
        $body = "Hello {$display_name},\n\nYour 6-digit One-Time Password (OTP) for login is: {$otp}\n\nThis OTP will expire in 5 minutes.\n\nIf you did not request this, please ignore this email.";
        $message = 'An OTP has been sent to your email.';
    }

    $mail_sent = wp_mail($user->user_email, $subject, $body, $headers);

    if (!$mail_sent) {
        return new WP_Error('gms_otp_email_failed', 'We could not send the OTP email right now. Please try again.');
    }

    return [
        'message' => $message,
        'requires_otp' => true,
        'token' => $token,
        'user_id' => $user->ID,
        'otp_context' => $context,
        'otp_expires_in' => $expires_in,
    ];
}

// User Login Handler
add_action('wp_ajax_gms_login', 'gms_ajax_login');
add_action('wp_ajax_nopriv_gms_login', 'gms_ajax_login');

function gms_ajax_login(): void
{
    check_ajax_referer('gms_auth_nonce', 'nonce');

    $username = isset($_POST['username']) ? sanitize_text_field(wp_unslash($_POST['username'])) : '';
    $password = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';

    if (empty($username) || empty($password)) {
        wp_send_json_error(['message' => 'Please enter your username/email and password.']);
    }

    $user = wp_authenticate($username, $password);

    if (is_wp_error($user)) {
        wp_send_json_error(['message' => 'Invalid username or password.']);
    }

    $otp_response = gms_send_user_otp($user, 'login');

    if (is_wp_error($otp_response)) {
        wp_send_json_error(['message' => $otp_response->get_error_message()]);
    }

    wp_send_json_success($otp_response);
}

add_action('wp_ajax_gms_resend_otp', 'gms_ajax_resend_otp');
add_action('wp_ajax_nopriv_gms_resend_otp', 'gms_ajax_resend_otp');

function gms_ajax_resend_otp(): void
{
    check_ajax_referer('gms_auth_nonce', 'nonce');

    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $token = isset($_POST['token']) ? sanitize_text_field(wp_unslash($_POST['token'])) : '';
    $requested_context = isset($_POST['otp_context']) ? sanitize_key(wp_unslash($_POST['otp_context'])) : '';

    if (!$user_id || empty($token)) {
        wp_send_json_error(['message' => 'OTP session invalid or expired. Please start again.']);
    }

    $saved_token = get_user_meta($user_id, '_gms_2fa_token', true);

    if (empty($saved_token) || !hash_equals((string) $saved_token, $token)) {
        wp_send_json_error(['message' => 'OTP session invalid or expired. Please start again.']);
    }

    $user = get_user_by('id', $user_id);

    if (!$user instanceof WP_User) {
        wp_send_json_error(['message' => 'We could not find your account. Please start again.']);
    }

    $saved_context = get_user_meta($user_id, '_gms_2fa_context', true);
    $otp_context = 'signup' === $saved_context || 'signup' === $requested_context ? 'signup' : 'login';
    $otp_response = gms_send_user_otp($user, $otp_context);

    if (is_wp_error($otp_response)) {
        wp_send_json_error(['message' => $otp_response->get_error_message()]);
    }

    wp_send_json_success($otp_response);
}

// User OTP Verification Handler
add_action('wp_ajax_gms_verify_otp', 'gms_verify_otp');
add_action('wp_ajax_nopriv_gms_verify_otp', 'gms_verify_otp');

function gms_verify_otp(): void
{
    check_ajax_referer('gms_auth_nonce', 'nonce');

    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $token = isset($_POST['token']) ? sanitize_text_field(wp_unslash($_POST['token'])) : '';
    $otp = isset($_POST['otp']) ? sanitize_text_field(wp_unslash($_POST['otp'])) : '';

    if (!$user_id || empty($token) || empty($otp)) {
        wp_send_json_error(['message' => 'Invalid request.']);
    }

    $saved_otp = get_user_meta($user_id, '_gms_2fa_otp', true);
    $saved_expires = get_user_meta($user_id, '_gms_2fa_otp_expires', true);
    $saved_token = get_user_meta($user_id, '_gms_2fa_token', true);

    if (empty($saved_otp) || empty($saved_token) || !hash_equals((string) $saved_token, $token)) {
        wp_send_json_error(['message' => 'OTP session invalid or expired.']);
    }

    if (time() > $saved_expires) {
        wp_send_json_error(['message' => 'OTP has expired. Please request a new OTP.']);
    }

    if ($otp !== $saved_otp) {
        wp_send_json_error(['message' => 'Invalid OTP.']);
    }

    $otp_context = get_user_meta($user_id, '_gms_2fa_context', true);

    delete_user_meta($user_id, '_gms_2fa_otp');
    delete_user_meta($user_id, '_gms_2fa_otp_expires');
    delete_user_meta($user_id, '_gms_2fa_token');
    delete_user_meta($user_id, '_gms_2fa_context');

    if ('signup' === $otp_context) {
        delete_user_meta($user_id, '_gms_signup_pending_verification');
    }

    wp_clear_auth_cookie();
    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true);

    wp_send_json_success([
        'message' => 'Verification successful!',
        'redirect_url' => gms_get_account_url(),
    ]);
}

// User Registration Handler
add_action('wp_ajax_gms_signup', 'gms_ajax_signup');
add_action('wp_ajax_nopriv_gms_signup', 'gms_ajax_signup');

function gms_ajax_signup(): void
{
    check_ajax_referer('gms_auth_nonce', 'nonce');

    $full_name = isset($_POST['full_name']) ? sanitize_text_field(wp_unslash($_POST['full_name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $password = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';
    $username = isset($_POST['username']) ? sanitize_user(wp_unslash($_POST['username']), true) : '';

    if (empty($email) || empty($password) || empty($username)) {
        wp_send_json_error(['message' => 'Please fill out all required fields.']);
    }

    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Please provide a valid email address.']);
    }

    if (strlen($password) < 6) {
        wp_send_json_error(['message' => 'Password must be at least 6 characters long.']);
    }

    if (empty($full_name)) {
        $full_name = $username;
    }

    $existing_user_id = email_exists($email);
    if (!$existing_user_id) {
        $existing_user_id = username_exists($username);
    }

    if ($existing_user_id) {
        if (get_user_meta((int) $existing_user_id, '_gms_signup_pending_verification', true)) {
            wp_send_json_error(['message' => 'Your account is already created. Please log in to receive a fresh OTP and continue.']);
        }

        wp_send_json_error(['message' => 'Username or email already exists.']);
    }

    $name_parts = preg_split('/\s+/', trim($full_name));
    $first_name = $name_parts[0] ?? $username;
    $last_name = count($name_parts) > 1 ? implode(' ', array_slice($name_parts, 1)) : '';

    $user_id = wp_insert_user([
        'user_login' => $username,
        'user_pass' => $password,
        'user_email' => $email,
        'display_name' => $full_name,
        'nickname' => $full_name,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'role' => get_option('default_role', 'subscriber'),
    ]);

    if (is_wp_error($user_id)) {
        wp_send_json_error(['message' => $user_id->get_error_message()]);
    } else {
        update_user_meta($user_id, '_gms_signup_pending_verification', 1);

        $user = get_user_by('id', $user_id);
        $otp_response = $user instanceof WP_User
            ? gms_send_user_otp($user, 'signup')
            : new WP_Error('gms_signup_otp_user_missing', 'Your account was created, but we could not prepare the OTP. Please log in to continue.');

        if (is_wp_error($otp_response)) {
            wp_send_json_error([
                'message' => 'Your account was created, but we could not send the OTP email right now. Please log in to request a new OTP.',
            ]);
        }

        wp_send_json_success($otp_response);
    }
}

add_action('wp_ajax_gms_logout', 'gms_ajax_logout');
add_action('wp_ajax_nopriv_gms_logout', 'gms_ajax_logout');

function gms_ajax_logout(): void
{
    check_ajax_referer('gms_auth_nonce', 'nonce');

    $redirect_url = isset($_POST['redirect_url'])
        ? esc_url_raw(wp_unslash($_POST['redirect_url']))
        : home_url('/');

    $redirect_url = wp_validate_redirect($redirect_url, home_url('/'));

    if (is_user_logged_in()) {
        wp_logout();
    }

    wp_send_json_success([
        'message' => 'Logout successful.',
        'redirect_url' => $redirect_url,
    ]);
}

/**
 * Customize the product reviews query on single product pages.
 *
 * This function limits the number of reviews to 5,
 * orders them by the highest rating, and only shows reviews
 * with a rating of 3 or higher.
 */
function custom_product_reviews_query( $query ) {
    // Only apply this logic on the frontend.
    if ( is_admin() ) {
        return;
    }

    // Get the post ID from the query vars.
    $post_id = $query->query_vars['post_id'] ?? 0;

    // Bail if we don't have a post ID or if it's not a product.
    if ( empty( $post_id ) || 'product' !== get_post_type( $post_id ) ) {
        return;
    }

    // Limit the number of reviews to 5 and order by highest rating first.
    $query->query_vars['number'] = 5;
    $query->query_vars['meta_key'] = 'rating';
    $query->query_vars['orderby'] = 'meta_value_num';
    $query->query_vars['order'] = 'DESC';

    // Add our rating condition to only show reviews with a rating of 3 or higher.
    $query->query_vars['meta_query'] = $query->query_vars['meta_query'] ?? [];
    $query->query_vars['meta_query'] = [
        'key'     => 'rating',
        'value'   => 3,
        'compare' => '>=',
        'type'    => 'NUMERIC',
    ];
}
add_action( 'pre_get_comments', 'custom_product_reviews_query', 10, 1 );
