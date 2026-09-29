<?php
/**
 * AL-MEHRAN MEGA MART
 * WooCommerce Compatibility Layer
 *
 * This file centralizes WooCommerce compatibility checks and declarations.
 * It does not attempt to "shield" the theme from every future update.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check whether WooCommerce is available.
 *
 * @return bool
 */
function amm_wc_is_available() {
    return class_exists( 'WooCommerce' );
}

/**
 * Get the installed WooCommerce version safely.
 *
 * @return string
 */
function amm_wc_get_version() {
    return defined( 'WC_VERSION' ) ? WC_VERSION : '';
}

/**
 * Check whether a value is a valid WooCommerce product object.
 *
 * @param mixed $product Product object.
 * @return bool
 */
function amm_wc_is_product( $product ) {
    return class_exists( 'WC_Product' ) && $product instanceof WC_Product;
}

/**
 * Safely retrieve a WooCommerce product.
 *
 * @param int $product_id Product ID.
 * @return WC_Product|false
 */
function amm_wc_get_product( $product_id ) {
    if ( ! amm_wc_is_available() || ! function_exists( 'wc_get_product' ) ) {
        return false;
    }

    $product = wc_get_product( absint( $product_id ) );

    return amm_wc_is_product( $product ) ? $product : false;
}

/**
 * Safely retrieve formatted product price.
 *
 * @param mixed $product Product object.
 * @return string
 */
function amm_wc_get_price_html( $product ) {
    if ( ! amm_wc_is_product( $product ) || ! method_exists( $product, 'get_price_html' ) ) {
        return '';
    }

    return $product->get_price_html();
}

/**
 * Safely retrieve product price.
 *
 * @param mixed $product Product object.
 * @return string
 */
function amm_wc_get_price( $product ) {
    if ( ! amm_wc_is_product( $product ) || ! method_exists( $product, 'get_price' ) ) {
        return '';
    }

    return $product->get_price();
}

/**
 * Safely retrieve product add-to-cart URL.
 *
 * @param mixed $product Product object.
 * @return string
 */
function amm_wc_get_add_to_cart_url( $product ) {
    if ( ! amm_wc_is_product( $product ) || ! method_exists( $product, 'add_to_cart_url' ) ) {
        return home_url( '/' );
    }

    return $product->add_to_cart_url();
}

/**
 * Check whether the WooCommerce cart is available.
 *
 * @return bool
 */
function amm_wc_cart_is_available() {
    return (
        amm_wc_is_available()
        && function_exists( 'WC' )
        && WC()
        && isset( WC()->cart )
        && WC()->cart instanceof WC_Cart
    );
}

/**
 * Safely retrieve the cart item count.
 *
 * @return int
 */
function amm_wc_get_cart_count() {
    if ( ! amm_wc_cart_is_available() || ! method_exists( WC()->cart, 'get_cart_contents_count' ) ) {
        return 0;
    }

    return (int) WC()->cart->get_cart_contents_count();
}

/**
 * Safely retrieve the formatted cart total.
 *
 * @return string
 */
function amm_wc_get_cart_total() {
    if ( ! amm_wc_cart_is_available() || ! method_exists( WC()->cart, 'get_cart_total' ) ) {
        return '';
    }

    return WC()->cart->get_cart_total();
}

/**
 * Safely retrieve the WooCommerce shop URL.
 *
 * @return string
 */
function amm_wc_get_shop_url() {
    if ( function_exists( 'wc_get_page_permalink' ) ) {
        return wc_get_page_permalink( 'shop' );
    }

    return home_url( '/shop/' );
}

/**
 * Declare HPOS compatibility.
 *
 * This declaration only covers WooCommerce High-Performance Order Storage.
 * It is not a guarantee against future WooCommerce changes.
 */
add_action(
    'before_woocommerce_init',
    function() {
        if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                'custom_order_tables',
                __FILE__,
                true
            );
        }
    }
);