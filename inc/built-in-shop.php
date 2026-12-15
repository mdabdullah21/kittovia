<?php
/**
 * Kittovia Self-Contained Built-in Shop & Cart Engine
 * Works standalone with zero plugins, and seamlessly bridges to WooCommerce if active.
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register built-in Custom Post Type & Taxonomies for standalone mode
 */
function kittovia_register_post_types() {
	// Only register if WooCommerce is not managing products
	if ( ! class_exists( 'WooCommerce' ) ) {
		register_post_type( 'kittovia_product', array(
			'labels' => array(
				'name'          => __( 'Products', 'kittovia' ),
				'singular_name' => __( 'Product', 'kittovia' ),
				'add_new_item'  => __( 'Add New Product', 'kittovia' ),
				'edit_item'     => __( 'Edit Product', 'kittovia' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'products' ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
			'menu_icon'     => 'dashicons-products',
			'show_in_rest'  => true,
		) );

		register_taxonomy( 'kittovia_cat', 'kittovia_product', array(
			'labels'        => array(
				'name'          => __( 'Product Categories', 'kittovia' ),
				'singular_name' => __( 'Category', 'kittovia' ),
			),
			'hierarchical'  => true,
			'public'        => true,
			'rewrite'       => array( 'slug' => 'cat' ),
			'show_in_rest'  => true,
		) );
	}
}
add_action( 'init', 'kittovia_register_post_types' );

/**
 * Get Built-in or WooCommerce Cart Count
 */
function kittovia_get_cart_count() {
	if ( class_exists( 'WooCommerce' ) && WC()->cart ) {
		return WC()->cart->get_cart_contents_count();
	}

	// Standalone session/cookie cart count
	$cart = kittovia_get_cookie_cart();
	$count = 0;
	foreach ( $cart as $item ) {
		$count += isset( $item['qty'] ) ? intval( $item['qty'] ) : 1;
	}
	return $count;
}

/**
 * Get cookie-based cart items
 */
function kittovia_get_cookie_cart() {
	if ( isset( $_COOKIE['kt_cart'] ) ) {
		$decoded = json_decode( stripslashes( $_COOKIE['kt_cart'] ), true );
		if ( is_array( $decoded ) ) {
			return $decoded;
		}
	}
	return array();
}

/**
 * Demo Products Fallback for Homepage & Shop
 */
function kittovia_get_products( $limit = 8 ) {
	$products = array();

	if ( class_exists( 'WooCommerce' ) ) {
		$args = array(
			'status'    => 'publish',
			'limit'     => $limit,
			'orderby'   => 'popularity',
			'order'     => 'DESC',
		);
		$wc_products = wc_get_products( $args );

		if ( ! empty( $wc_products ) ) {
			foreach ( $wc_products as $p ) {
				$image_url = wp_get_attachment_image_url( $p->get_image_id(), 'medium_large' );
				if ( ! $image_url ) {
					$image_url = get_template_directory_uri() . '/assets/images/product-1.webp';
				}
				$products[] = array(
					'id'            => $p->get_id(),
					'title'         => $p->get_name(),
					'price'         => $p->get_price_html(),
					'raw_price'     => $p->get_price(),
					'link'          => get_permalink( $p->get_id() ),
					'image'         => $image_url,
					'rating'        => $p->get_average_rating() ? $p->get_average_rating() : '5.0',
					'rating_count'  => $p->get_review_count() ? $p->get_review_count() : 12,
					'tag'           => $p->is_featured() ? __( 'Popular', 'kittovia' ) : __( 'Nap-Ready', 'kittovia' ),
					'tag_color'     => 'butter',
					'is_wc'         => true,
				);
			}
			return $products;
		}
	}

	// High quality default Kittovia cat accessories
	$defaults = array(
		array(
			'id'           => 101,
			'title'        => 'Marshmallow Cloud Donut Bed',
			'price'        => '£34.00',
			'raw_price'    => '34.00',
			'link'         => home_url( '/#product-donut-bed' ),
			'image'        => get_template_directory_uri() . '/assets/images/product-1.webp',
			'rating'       => '5.0',
			'rating_count' => 148,
			'tag'          => 'BEST SELLER',
			'tag_color'    => 'tangerine',
			'is_wc'        => false,
		),
		array(
			'id'           => 102,
			'title'        => 'Ergonomic Ceramic Whisker-Relief Bowl',
			'price'        => '£19.50',
			'raw_price'    => '19.50',
			'link'         => home_url( '/#product-whisker-bowl' ),
			'image'        => get_template_directory_uri() . '/assets/images/product-2.webp',
			'rating'       => '4.9',
			'rating_count' => 84,
			'tag'          => 'WHISKER SAFE',
			'tag_color'    => 'butter',
			'is_wc'        => false,
		),
		array(
			'id'           => 103,
			'title'        => 'Interactive Feathers Spinning Laser Chaser',
			'price'        => '£26.00',
			'raw_price'    => '26.00',
			'link'         => home_url( '/#product-feather-laser' ),
			'image'        => get_template_directory_uri() . '/assets/images/product-3.webp',
			'rating'       => '4.8',
			'rating_count' => 62,
			'tag'          => 'ENERGY BUSTER',
			'tag_color'    => 'blush',
			'is_wc'        => false,
		),
		array(
			'id'           => 104,
			'title'        => 'Gentle Self-Cleaning Grooming Slicker Brush',
			'price'        => '£15.00',
			'raw_price'    => '15.00',
			'link'         => home_url( '/#product-slicker-brush' ),
			'image'        => get_template_directory_uri() . '/assets/images/product-4.webp',
			'rating'       => '5.0',
			'rating_count' => 112,
			'tag'          => 'ZERO HAIR FLYAWAY',
			'tag_color'    => 'lilac',
			'is_wc'        => false,
		),
		array(
			'id'           => 105,
			'title'        => 'Corduroy Tunnel & Hideaway Lounge',
			'price'        => '£38.00',
			'raw_price'    => '38.00',
			'link'         => home_url( '/#product-corduroy-tunnel' ),
			'image'        => get_template_directory_uri() . '/assets/images/cat-nap.webp',
			'rating'       => '4.9',
			'rating_count' => 47,
			'tag'          => 'COZY HIDEOUT',
			'tag_color'    => 'butter',
			'is_wc'        => false,
		),
		array(
			'id'           => 106,
			'title'        => 'Organic Catnip Matatabi Dental Chews (Pack of 5)',
			'price'        => '£12.50',
			'raw_price'    => '12.50',
			'link'         => home_url( '/#product-dental-chews' ),
			'image'        => get_template_directory_uri() . '/assets/images/cat-snack.webp',
			'rating'       => '4.8',
			'rating_count' => 93,
			'tag'          => '100% ORGANIC',
			'tag_color'    => 'blush',
			'is_wc'        => false,
		),
		array(
			'id'           => 107,
			'title'        => 'Velvet Harness & No-Escape Leash Set',
			'price'        => '£22.00',
			'raw_price'    => '22.00',
			'link'         => home_url( '/#product-velvet-harness' ),
			'image'        => get_template_directory_uri() . '/assets/images/cat-play.webp',
			'rating'       => '5.0',
			'rating_count' => 76,
			'tag'          => 'ESCAPE PROOF',
			'tag_color'    => 'tangerine',
			'is_wc'        => false,
		),
		array(
			'id'           => 108,
			'title'        => 'Ceramic Waterfall Water Fountain (Ultra-Quiet)',
			'price'        => '£42.00',
			'raw_price'    => '42.00',
			'link'         => home_url( '/#product-water-fountain' ),
			'image'        => get_template_directory_uri() . '/assets/images/cat-groom.webp',
			'rating'       => '4.9',
			'rating_count' => 129,
			'tag'          => 'HYDRATION HERO',
			'tag_color'    => 'lilac',
			'is_wc'        => false,
		),
	);

	return array_slice( $defaults, 0, $limit );
}

/**
 * AJAX Add to Cart Handler (Works with WooCommerce or Standalone)
 */
function kittovia_ajax_add_to_cart() {
	check_ajax_referer( 'kittovia_nonce', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? sanitize_text_field( $_POST['product_id'] ) : 0;
	$qty        = isset( $_POST['qty'] ) ? intval( $_POST['qty'] ) : 1;
	$title      = isset( $_POST['title'] ) ? sanitize_text_field( $_POST['title'] ) : '';
	$price      = isset( $_POST['price'] ) ? sanitize_text_field( $_POST['price'] ) : '';
	$image      = isset( $_POST['image'] ) ? esc_url_raw( $_POST['image'] ) : '';

	if ( class_exists( 'WooCommerce' ) && is_numeric( $product_id ) && intval( $product_id ) > 0 && function_exists( 'wc_get_product' ) && wc_get_product( $product_id ) ) {
		WC()->cart->add_to_cart( intval( $product_id ), $qty );
		$count = WC()->cart->get_cart_contents_count();
		$cart_html = kittovia_render_mini_cart_content();
		wp_send_json_success( array(
			'count'     => $count,
			'cart_html' => $cart_html,
			'message'   => sprintf( __( '%s added to bag!', 'kittovia' ), $title ),
		) );
	}

	// Standalone cookie-based cart
	$cart = kittovia_get_cookie_cart();
	$found = false;
	foreach ( $cart as &$item ) {
		if ( $item['id'] == $product_id ) {
			$item['qty'] += $qty;
			$found = true;
			break;
		}
	}
	unset( $item );

	if ( ! $found ) {
		$cart[] = array(
			'id'    => $product_id,
			'title' => $title ? $title : __( 'Cat Accessory', 'kittovia' ),
			'price' => $price ? $price : '£24.00',
			'image' => $image,
			'qty'   => $qty,
		);
	}

	setcookie( 'kt_cart', wp_json_encode( $cart ), time() + ( 86400 * 30 ), COOKIEPATH, COOKIE_DOMAIN );

	$count = 0;
	foreach ( $cart as $item ) {
		$count += $item['qty'];
	}

	wp_send_json_success( array(
		'count'     => $count,
		'cart_html' => kittovia_render_standalone_cart_content( $cart ),
		'message'   => sprintf( __( '%s added to your bag!', 'kittovia' ), $title ),
	) );
}
add_action( 'wp_ajax_kittovia_add_to_cart', 'kittovia_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_kittovia_add_to_cart', 'kittovia_ajax_add_to_cart' );

/**
 * Render Mini-cart drawer content
 */
function kittovia_render_standalone_cart_content( $cart = null ) {
	if ( $cart === null ) {
		$cart = kittovia_get_cookie_cart();
	}

	ob_start();
	if ( empty( $cart ) ) : ?>
		<div class="kt-mini-cart-empty">
			<div class="kt-empty-icon"><?php kittovia_svg( 'paw', array( 'width' => 48, 'height' => 48 ) ); ?></div>
			<h4><?php esc_html_e( 'Your bag is empty!', 'kittovia' ); ?></h4>
			<p><?php esc_html_e( 'Your cat is waiting for some goodies.', 'kittovia' ); ?></p>
			<a href="#bestsellers" class="kt-btn kt-btn-primary kt-btn-sm kt-close-cart"><?php esc_html_e( 'Explore Best Sellers', 'kittovia' ); ?></a>
		</div>
	<?php else :
		$total = 0;
		?>
		<ul class="kt-mini-cart-list">
			<?php foreach ( $cart as $item ) :
				$price_clean = floatval( preg_replace( '/[^\d.]/', '', $item['price'] ) );
				$subtotal = $price_clean * $item['qty'];
				$total += $subtotal;
			?>
				<li class="kt-mini-cart-item">
					<div class="kt-cart-item-img">
						<?php if ( ! empty( $item['image'] ) ) : ?>
							<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" width="64" height="64" />
						<?php else : ?>
							<div class="kt-placeholder-thumb"><?php kittovia_svg( 'paw' ); ?></div>
						<?php endif; ?>
					</div>
					<div class="kt-cart-item-info">
						<h5><?php echo esc_html( $item['title'] ); ?></h5>
						<span class="kt-cart-item-meta"><?php echo esc_html( $item['qty'] ); ?> × <?php echo esc_html( $item['price'] ); ?></span>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="kt-mini-cart-footer">
			<div class="kt-cart-subtotal">
				<span><?php esc_html_e( 'Subtotal', 'kittovia' ); ?>:</span>
				<strong>£<?php echo esc_html( number_format( $total, 2 ) ); ?></strong>
			</div>
			<p class="kt-free-shipping-tag"><?php esc_html_e( '✦ Free UK delivery on orders over £35', 'kittovia' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/cart' ) ); ?>" class="kt-btn kt-btn-ink kt-btn-block"><?php esc_html_e( 'View Bag & Checkout', 'kittovia' ); ?></a>
		</div>
	<?php endif;
	return ob_get_clean();
}

/**
 * Render WooCommerce Mini Cart content if WC is active
 */
function kittovia_render_mini_cart_content() {
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		return kittovia_render_standalone_cart_content();
	}

	ob_start();
	if ( WC()->cart->is_empty() ) : ?>
		<div class="kt-mini-cart-empty">
			<div class="kt-empty-icon"><?php kittovia_svg( 'paw', array( 'width' => 48, 'height' => 48 ) ); ?></div>
			<h4><?php esc_html_e( 'Your bag is empty!', 'kittovia' ); ?></h4>
			<p><?php esc_html_e( 'Your cat is waiting for some treats.', 'kittovia' ); ?></p>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="kt-btn kt-btn-primary kt-btn-sm kt-close-cart"><?php esc_html_e( 'Explore Shop', 'kittovia' ); ?></a>
		</div>
	<?php else : ?>
		<ul class="kt-mini-cart-list">
			<?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
				$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
				if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 ) :
			?>
				<li class="kt-mini-cart-item">
					<div class="kt-cart-item-img">
						<?php echo $_product->get_image( array( 64, 64 ) ); ?>
					</div>
					<div class="kt-cart-item-info">
						<h5><?php echo esc_html( $_product->get_name() ); ?></h5>
						<span class="kt-cart-item-meta"><?php echo esc_html( $cart_item['quantity'] ); ?> × <?php echo WC()->cart->get_product_price( $_product ); ?></span>
					</div>
				</li>
			<?php endif; endforeach; ?>
		</ul>
		<div class="kt-mini-cart-footer">
			<div class="kt-cart-subtotal">
				<span><?php esc_html_e( 'Subtotal', 'kittovia' ); ?>:</span>
				<strong><?php echo WC()->cart->get_cart_subtotal(); ?></strong>
			</div>
			<p class="kt-free-shipping-tag"><?php esc_html_e( '✦ Free UK delivery on orders over £35', 'kittovia' ); ?></p>
			<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="kt-btn kt-btn-ink kt-btn-block"><?php esc_html_e( 'Proceed to Checkout', 'kittovia' ); ?></a>
		</div>
	<?php endif;
	return ob_get_clean();
}
