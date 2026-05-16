<?php

/**
 * Template override for WooCommerce single products.
 *
 * This file ensures WooCommerce uses your Sage Blade view instead of the built-in plugin template.
 */

if (! function_exists('roots\view')) {
    return;
}

echo \Roots\view('woocommerce.single-product')->render();