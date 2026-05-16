<?php

/**
 * Template override for WooCommerce product category archives (product_cat).
 */

if (! function_exists('roots\view')) {
    return;
}

echo \Roots\view('woocommerce.taxonomy-product_cat')->render();
