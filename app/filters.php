<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * Optimize WooCommerce: remove styles and scripts from standard pages.
 * The custom account experience now lives in the theme, so WooCommerce
 * assets are only needed for shop, cart, and checkout flows.
 */
add_action('wp_enqueue_scripts', function () {
    if (function_exists('is_woocommerce')) {
        if (!is_woocommerce() && !is_cart() && !is_checkout()) {
            // Dequeue WooCommerce styles
            wp_dequeue_style('woocommerce-layout');
            wp_dequeue_style('woocommerce-smallscreen');
            wp_dequeue_style('woocommerce-general');
            wp_dequeue_style('wc-blocks-style'); // Remove WooCommerce block styles

            // Dequeue WooCommerce scripts (including the heavy cart-fragments)
            wp_dequeue_script('wc-cart-fragments');
            wp_dequeue_script('woocommerce');
            wp_dequeue_script('wc-add-to-cart');
        }
    }
}, 99);


