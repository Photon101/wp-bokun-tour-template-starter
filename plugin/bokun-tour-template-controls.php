<?php
/**
 * Plugin Name: Bokun Tour Template Controls
 * Description: Hides WooCommerce booking controls on selected tour products while preserving Elementor content and Bokun widgets.
 * Version: 0.1.0
 * Author: Photon101
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

function photon101_bokun_is_enabled_product(): bool
{
    if (!function_exists('is_product') || !is_product()) {
        return false;
    }

    $product_id = get_queried_object_id();
    if (!$product_id) {
        return false;
    }

    return get_post_meta($product_id, 'bokun_booking_enabled', true) === 'yes';
}

function photon101_bokun_body_class(array $classes): array
{
    if (photon101_bokun_is_enabled_product()) {
        $classes[] = 'bokun-tour-product';
    }

    return $classes;
}
add_filter('body_class', 'photon101_bokun_body_class');

function photon101_bokun_enqueue_styles(): void
{
    if (!photon101_bokun_is_enabled_product()) {
        return;
    }

    wp_enqueue_style(
        'photon101-bokun-tour-template-controls',
        plugin_dir_url(__FILE__) . 'bokun-tour-template-controls.css',
        [],
        '0.1.0'
    );
}
add_action('wp_enqueue_scripts', 'photon101_bokun_enqueue_styles');

function photon101_bokun_remove_cart_hooks(): void
{
    if (!photon101_bokun_is_enabled_product()) {
        return;
    }

    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
}
add_action('wp', 'photon101_bokun_remove_cart_hooks');

