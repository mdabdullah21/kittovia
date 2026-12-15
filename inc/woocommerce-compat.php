<?php
/**
 * Kittovia WooCommerce Compatibility Layer
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WooCommerce' ) ) {
	// Remove default WooCommerce wrappers
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

	// Add Kittovia custom wrappers
	add_action( 'woocommerce_before_main_content', 'kittovia_wc_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'kittovia_wc_wrapper_end', 10 );

	function kittovia_wc_wrapper_start() {
		echo '<main id="primary" class="site-main kt-wc-main"><div class="kt-container">';
	}

	function kittovia_wc_wrapper_end() {
		echo '</div></main>';
	}

	// Update WooCommerce cart fragments for live AJAX counter
	add_filter( 'woocommerce_add_to_cart_fragments', 'kittovia_wc_cart_fragments' );
	function kittovia_wc_cart_fragments( $fragments ) {
		$fragments['span.kt-cart-count'] = '<span class="kt-cart-count kt-badge-bump">' . WC()->cart->get_cart_contents_count() . '</span>';
		return $fragments;
	}
}
