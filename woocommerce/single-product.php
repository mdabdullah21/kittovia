<?php
/**
 * WooCommerce Single Product Template Override
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header( 'shop' );
?>

<main id="primary" class="site-main kt-product-page-wrap">
	<div class="kt-container">

		<?php
		/**
		 * woocommerce_before_main_content hook.
		 */
		do_action( 'woocommerce_before_main_content' );
		?>

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>

			<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'kt-product-layout', $product ); ?>>

				<!-- Left Gallery Column -->
				<div class="kt-gallery-wrap">
					<div class="kt-main-gallery-card">
						<?php
						/**
						 * Hook: woocommerce_before_single_product_summary.
						 *
						 * @hooked woocommerce_show_product_sale_flash - 10
						 * @hooked woocommerce_show_product_images - 20
						 */
						do_action( 'woocommerce_before_single_product_summary' );
						?>
					</div>
				</div>

				<!-- Right Summary Column -->
				<div class="kt-product-summary entry-summary">
					<div class="kt-product-tag-wrap">
						<span class="kt-badge kt-badge-tangerine kt-tilt-right"><?php esc_html_e( 'NAP-TESTED ✦ UK DROP', 'kittovia' ); ?></span>
					</div>

					<h1 class="kt-single-product-title"><?php the_title(); ?></h1>

					<!-- Rating summary -->
					<a href="#reviews" class="kt-rating-summary-link">
						<?php
						if ( function_exists( 'woocommerce_template_single_rating' ) ) {
							woocommerce_template_single_rating();
						}
						?>
					</a>

					<!-- Price -->
					<div class="kt-price-wrap">
						<span class="kt-current-price"><?php woocommerce_template_single_price(); ?></span>
					</div>

					<!-- Short description -->
					<div class="kt-product-excerpt">
						<?php woocommerce_template_single_excerpt(); ?>
					</div>

					<!-- Add to cart & swatches -->
					<div class="kt-purchase-actions">
						<?php woocommerce_template_single_add_to_cart(); ?>
					</div>

					<!-- Delivery & Returns Info Box -->
					<div class="kt-delivery-info-box">
						<ul class="kt-delivery-perks">
							<li>
								<span class="kt-perk-icon">🚚</span>
								<div>
									<strong><?php esc_html_e( 'Free UK Delivery over [AMOUNT]', 'kittovia' ); ?></strong>
									<p><?php esc_html_e( 'Dispatched in 24 hours. Tracked 48-hour delivery across the UK.', 'kittovia' ); ?></p>
								</div>
							</li>
							<li>
								<span class="kt-perk-icon">🐾</span>
								<div>
									<strong><?php esc_html_e( '[X]-day returns guarantee', 'kittovia' ); ?></strong>
									<p><?php esc_html_e( 'Try it at home. If your feline isn’t completely smitten, return for a full refund.', 'kittovia' ); ?></p>
								</div>
							</li>
							<li>
								<span class="kt-perk-icon">🔒</span>
								<div>
									<strong><?php esc_html_e( 'Secure UK Checkout', 'kittovia' ); ?></strong>
									<p><?php esc_html_e( 'Apple Pay, Google Pay, Visa, Mastercard with SSL bank-grade encryption.', 'kittovia' ); ?></p>
								</div>
							</li>
						</ul>
					</div>

					<!-- Details Accordion -->
					<div class="kt-accordion-group">
						<div class="kt-accordion-item kt-open">
							<button type="button" class="kt-accordion-header" aria-expanded="true">
								<span><?php esc_html_e( 'Materials & Care Instructions', 'kittovia' ); ?></span>
								<span class="kt-accordion-icon"><?php kittovia_svg( 'chevron-down', array( 'width' => 18, 'height' => 18 ) ); ?></span>
							</button>
							<div class="kt-accordion-content" style="max-height: 200px;">
								<p><?php esc_html_e( 'Cover: 100% hypoallergenic faux shag fur. Base: Water-resistant, anti-slip silicone grip dots. Machine washable on gentle cold cycle (30°C). Air dry or tumble dry low.', 'kittovia' ); ?></p>
							</div>
						</div>

						<div class="kt-accordion-item">
							<button type="button" class="kt-accordion-header" aria-expanded="false">
								<span><?php esc_html_e( 'Feline Sizing & Weight Guide', 'kittovia' ); ?></span>
								<span class="kt-accordion-icon"><?php kittovia_svg( 'chevron-down', array( 'width' => 18, 'height' => 18 ) ); ?></span>
							</button>
							<div class="kt-accordion-content">
								<p><?php esc_html_e( 'Small: 50cm diameter (suitable for kittens and cats up to 5kg). Medium: 60cm diameter (suitable for adult cats up to 9kg or bonded pairs).', 'kittovia' ); ?></p>
							</div>
						</div>

						<div class="kt-accordion-item">
							<button type="button" class="kt-accordion-header" aria-expanded="false">
								<span><?php esc_html_e( 'Shipping & Dispatch Timelines', 'kittovia' ); ?></span>
								<span class="kt-accordion-icon"><?php kittovia_svg( 'chevron-down', array( 'width' => 18, 'height' => 18 ) ); ?></span>
							</button>
							<div class="kt-accordion-content">
								<p><?php esc_html_e( 'Orders placed before 2 PM GMT are packed and dispatched the same day. Tracking link emailed automatically upon Royal Mail / courier scan.', 'kittovia' ); ?></p>
							</div>
						</div>
					</div>

				</div>
			</div>

			<!-- Product Reviews & Up-sells / Related -->
			<?php
			/**
			 * Hook: woocommerce_after_single_product_summary.
			 *
			 * @hooked woocommerce_output_product_data_tabs - 10
			 * @hooked woocommerce_upsell_display - 15
			 * @hooked woocommerce_output_related_products - 20
			 */
			do_action( 'woocommerce_after_single_product_summary' );
			?>

		<?php endwhile; // end of the loop. ?>

		<?php
		/**
		 * woocommerce_after_main_content hook.
		 */
		do_action( 'woocommerce_after_main_content' );
		?>

	</div>
</main>

<?php
get_footer( 'shop' );
