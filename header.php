<?php
/**
 * Kittovia Theme Header
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'kittovia' ); ?></a>

<!-- 1. Scrolling announcement marquee (ink bar) -->
<?php
$announcement_enabled = get_theme_mod( 'kt_announcement_enabled', true );
$announcement_text    = get_theme_mod( 'kt_announcement_text', '✦ FREE UK DELIVERY OVER £35 ✦ 30-DAY NAP GUARANTEE ✦ PREMIUM FELINE ACCESSORIES ✦ DISPATCHED IN 24H ✦' );
if ( $announcement_enabled ) :
?>
<div class="kt-announcement-bar" role="region" aria-label="<?php esc_attr_e( 'Store announcement', 'kittovia' ); ?>">
	<div class="kt-marquee-track">
		<div class="kt-marquee-content">
			<span><?php echo esc_html( $announcement_text ); ?></span>
			<span><?php echo esc_html( $announcement_text ); ?></span>
			<span><?php echo esc_html( $announcement_text ); ?></span>
			<span><?php echo esc_html( $announcement_text ); ?></span>
		</div>
	</div>
</div>
<?php endif; ?>

<!-- 2. Header: logo (cat-ear mark + "kittovia" wordmark), nav, search, bag button with live cart count -->
<header id="masthead" class="kt-header">
	<div class="kt-container kt-header-inner">
		<!-- Brand Logo -->
		<div class="kt-branding">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kt-logo-link" rel="home">
				<span class="kt-cat-ear-mark" aria-hidden="true"><?php kittovia_svg( 'cat-ears' ); ?></span>
				<span class="kt-brand-wordmark">kittovia</span>
			</a>
		</div>

		<!-- Desktop Navigation -->
		<nav id="site-navigation" class="kt-main-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'kittovia' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'kt-nav-list',
				) );
			} else {
				// Default quick links matching design
				echo '<ul class="kt-nav-list">';
				echo '<li><a href="' . esc_url( home_url( '/#categories' ) ) . '">' . esc_html__( 'Categories', 'kittovia' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/#bestsellers' ) ) . '">' . esc_html__( 'Best Sellers', 'kittovia' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/#spotlights' ) ) . '">' . esc_html__( 'Story', 'kittovia' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/#reviews' ) ) . '">' . esc_html__( 'Reviews', 'kittovia' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</nav>

		<!-- Actions: Search & Live Bag Button -->
		<div class="kt-header-actions">
			<button type="button" class="kt-icon-btn kt-search-trigger" aria-label="<?php esc_attr_e( 'Search products', 'kittovia' ); ?>">
				<?php kittovia_svg( 'search', array( 'width' => 22, 'height' => 22 ) ); ?>
			</button>

			<button type="button" class="kt-bag-btn kt-cart-trigger" aria-label="<?php esc_attr_e( 'View shopping bag', 'kittovia' ); ?>" aria-haspopup="dialog">
				<span class="kt-bag-icon" aria-hidden="true"><?php kittovia_svg( 'bag', array( 'width' => 22, 'height' => 22 ) ); ?></span>
				<span class="kt-cart-count" aria-live="polite"><?php echo esc_html( kittovia_get_cart_count() ); ?></span>
			</button>

			<!-- Mobile Hamburger -->
			<button type="button" id="kt-mobile-menu-toggle" class="kt-mobile-toggle" aria-controls="kt-mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'kittovia' ); ?>">
				<span class="kt-hamburger-line"></span>
				<span class="kt-hamburger-line"></span>
				<span class="kt-hamburger-line"></span>
			</button>
		</div>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div id="kt-mobile-nav" class="kt-mobile-menu" aria-hidden="true">
		<div class="kt-mobile-menu-inner">
			<div class="kt-mobile-menu-header">
				<span class="kt-brand-wordmark">kittovia</span>
			</div>
			<ul class="kt-mobile-nav-list">
				<li><a href="<?php echo esc_url( home_url( '/#categories' ) ); ?>"><?php esc_html_e( 'Categories', 'kittovia' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#bestsellers' ) ); ?>"><?php esc_html_e( 'Best Sellers', 'kittovia' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#spotlights' ) ); ?>"><?php esc_html_e( 'Story & Science', 'kittovia' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'kittovia' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#promises' ) ); ?>"><?php esc_html_e( 'Our Promises', 'kittovia' ); ?></a></li>
			</ul>
		</div>
	</div>
</header>

<!-- Search Modal -->
<div id="kt-search-modal" class="kt-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search', 'kittovia' ); ?>">
	<div class="kt-modal-backdrop kt-close-search"></div>
	<div class="kt-modal-content">
		<button type="button" class="kt-modal-close kt-close-search" aria-label="<?php esc_attr_e( 'Close search', 'kittovia' ); ?>">
			<?php kittovia_svg( 'close', array( 'width' => 24, 'height' => 24 ) ); ?>
		</button>
		<form role="search" method="get" class="kt-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="kt-search-input" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'kittovia' ); ?></label>
			<div class="kt-search-input-wrap">
				<input type="search" id="kt-search-input" class="kt-search-field" placeholder="<?php esc_attr_e( 'Search beds, bowls, toys, scratchers...', 'kittovia' ); ?>" value="<?php echo get_search_query(); ?>" name="s" required />
				<button type="submit" class="kt-btn kt-btn-primary kt-search-submit"><?php esc_html_e( 'Search', 'kittovia' ); ?></button>
			</div>
		</form>
	</div>
</div>

<!-- Slide-out Cart Drawer -->
<div id="kt-cart-overlay" class="kt-drawer-backdrop" tabindex="-1"></div>
<aside id="kt-cart-drawer" class="kt-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Shopping Bag', 'kittovia' ); ?>" aria-hidden="true">
	<div class="kt-drawer-header">
		<div class="kt-drawer-title-wrap">
			<span class="kt-paw-badge" aria-hidden="true"><?php kittovia_svg( 'paw', array( 'width' => 20, 'height' => 20 ) ); ?></span>
			<h3><?php esc_html_e( 'Your Shopping Bag', 'kittovia' ); ?></h3>
		</div>
		<button type="button" class="kt-icon-btn kt-close-cart" aria-label="<?php esc_attr_e( 'Close bag', 'kittovia' ); ?>">
			<?php kittovia_svg( 'close', array( 'width' => 22, 'height' => 22 ) ); ?>
		</button>
	</div>
	<div id="kt-cart-drawer-body" class="kt-drawer-body">
		<?php echo kittovia_render_standalone_cart_content(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</aside>
