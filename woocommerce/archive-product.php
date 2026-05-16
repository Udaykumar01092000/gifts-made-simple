<?php

/**
 * Template override for WooCommerce product archives (shop + categories).
 *
 * This file ensures WooCommerce uses your Sage Blade view instead of the built-in plugin template.
 */

if (! function_exists('roots\view')) {
    return;
}

echo \Roots\view('woocommerce.archive-product')->render();
