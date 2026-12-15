<?php
/**
 * Kittovia Theme Functions and Definitions
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KITTOVIA_VERSION', '1.0.0' );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function kittovia_setup() {
	load_theme_textdomain( 'kittovia', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// WooCommerce supports
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'kittovia' ),
		'footer'  => esc_html__( 'Footer Menu', 'kittovia' ),
	) );
}
add_action( 'after_setup_theme', 'kittovia_setup' );

/**
 * Enqueue scripts and styles conditionally for high PageSpeed
 */
function kittovia_scripts() {
	$uri = get_template_directory_uri();

	// Core tokens and reset (loaded everywhere)
	wp_enqueue_style( 'kittovia-main', $uri . '/assets/css/main.css', array(), KITTOVIA_VERSION );

	// Front page specific CSS
	if ( is_front_page() ) {
		wp_enqueue_style( 'kittovia-front-page', $uri . '/assets/css/front-page.css', array( 'kittovia-main' ), KITTOVIA_VERSION );
	}

	// Product / Shop pages CSS
	if ( ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_product() || is_shop() || is_product_category() ) ) || is_singular( 'kittovia_product' ) || is_post_type_archive( 'kittovia_product' ) ) {
		wp_enqueue_style( 'kittovia-product', $uri . '/assets/css/product.css', array( 'kittovia-main' ), KITTOVIA_VERSION );
	}

	// Cart & Checkout pages CSS
	if ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) || is_page( 'cart' ) || is_page( 'checkout' ) ) {
		wp_enqueue_style( 'kittovia-cart-checkout', $uri . '/assets/css/cart-checkout.css', array( 'kittovia-main' ), KITTOVIA_VERSION );
	}

	// Signature paw-print cursor trail (loaded site-wide for delightful feline interaction)
	wp_enqueue_style( 'kittovia-paw-trail', $uri . '/assets/css/paw-trail.css', array(), KITTOVIA_VERSION );
	wp_enqueue_script( 'kittovia-paw-trail', $uri . '/assets/js/paw-trail.js', array(), KITTOVIA_VERSION, true );

	// Core interactive JS (drawer, mobile nav, steppers)
	wp_enqueue_script( 'kittovia-main', $uri . '/assets/js/main.js', array(), KITTOVIA_VERSION, true );
	wp_enqueue_script( 'kittovia-ajax-cart', $uri . '/assets/js/ajax-cart.js', array(), KITTOVIA_VERSION, true );

	wp_localize_script( 'kittovia-ajax-cart', 'kittoviaData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'kittovia_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'kittovia_scripts' );

/**
 * Add defer attribute to Kittovia JS files for performance
 */
function kittovia_defer_scripts( $tag, $handle, $src ) {
	$defer_handles = array( 'kittovia-main', 'kittovia-ajax-cart', 'kittovia-paw-trail' );
	if ( in_array( $handle, $defer_handles, true ) ) {
		return str_replace( ' src', ' defer="defer" src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'kittovia_defer_scripts', 10, 3 );

/**
 * Preload self-hosted primary fonts in header
 */
function kittovia_preload_fonts() {
	$font_uri = get_template_directory_uri() . '/assets/fonts/';
	echo '<link rel="preload" href="' . esc_url( $font_uri . 'BricolageGrotesque.woff2' ) . '" as="font" type="font/woff2" crossorigin="anonymous">' . "\n";
	echo '<link rel="preload" href="' . esc_url( $font_uri . 'DMSans.woff2' ) . '" as="font" type="font/woff2" crossorigin="anonymous">' . "\n";
}
add_action( 'wp_head', 'kittovia_preload_fonts', 1 );

/**
 * Remove unused emoji and core bloat for max PageSpeed
 */
function kittovia_clean_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'kittovia_clean_head' );

/**
 * Include modular components
 */
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/built-in-shop.php';
require_once get_template_directory() . '/inc/reviews-system.php';
require_once get_template_directory() . '/inc/woocommerce-compat.php';
