<?php
/**
 * Kittovia Theme Footer
 * Includes Section 11 (Newsletter with cat-ear shape) & Section 12 (Giant kittovia wordmark footer)
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- 11. Newsletter block with cat-ear shape on top -->
<section class="kt-newsletter-section" id="newsletter">
	<div class="kt-container">
		<div class="kt-newsletter-wrap">
			<!-- Cat-ear shaped top silhouette -->
			<div class="kt-cat-ear-shape" aria-hidden="true">
				<?php kittovia_svg( 'cat-ears-banner' ); ?>
			</div>

			<div class="kt-newsletter-card">
				<div class="kt-newsletter-content">
					<span class="kt-badge kt-badge-butter kt-tilt-left"><?php esc_html_e( '✦ THE KITTOVIA CLUB', 'kittovia' ); ?></span>
					<h2><?php esc_html_e( 'Join the Inner Feline Circle', 'kittovia' ); ?></h2>
					<p><?php esc_html_e( 'Receive 10% off your first drop, early access to new releases, and curated feline welfare notes. Zero spam, ever.', 'kittovia' ); ?></p>
					
					<form class="kt-newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing! Your 10% code is: PURR10');">
						<div class="kt-form-group">
							<input type="email" placeholder="<?php esc_attr_e( 'Enter your email address...', 'kittovia' ); ?>" required aria-label="<?php esc_attr_e( 'Email address', 'kittovia' ); ?>" />
							<button type="submit" class="kt-btn kt-btn-primary">
								<span><?php esc_html_e( 'Get 10% Off', 'kittovia' ); ?></span>
								<?php kittovia_svg( 'arrow-right', array( 'width' => 18, 'height' => 18 ) ); ?>
							</button>
						</div>
						<p class="kt-form-microtext"><?php esc_html_e( '✦ No spam. Unsubscribe at any time with one click.', 'kittovia' ); ?></p>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 12. Footer with giant "kittovia" wordmark -->
<footer id="colophon" class="kt-footer">
	<div class="kt-container">
		<div class="kt-footer-main">
			<div class="kt-footer-col kt-footer-about">
				<div class="kt-branding">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kt-logo-link">
						<span class="kt-cat-ear-mark" aria-hidden="true"><?php kittovia_svg( 'cat-ears' ); ?></span>
						<span class="kt-brand-wordmark">kittovia</span>
					</a>
				</div>
				<p class="kt-footer-bio">
					<?php esc_html_e( 'Premium cat essentials designed in the UK. Nap-tested, whisper-quiet, and crafted for discerning felines.', 'kittovia' ); ?>
				</p>
				<div class="kt-country-badge">
					<span>🇬🇧</span>
					<span><?php esc_html_e( 'United Kingdom & Europe', 'kittovia' ); ?></span>
				</div>
			</div>

			<div class="kt-footer-col">
				<h4 class="kt-footer-heading"><?php esc_html_e( 'Explore', 'kittovia' ); ?></h4>
				<ul class="kt-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/#categories' ) ); ?>"><?php esc_html_e( 'Play Collection', 'kittovia' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#categories' ) ); ?>"><?php esc_html_e( 'Sleep & Nap Beds', 'kittovia' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#categories' ) ); ?>"><?php esc_html_e( 'Snack & Whisker Bowls', 'kittovia' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#categories' ) ); ?>"><?php esc_html_e( 'Grooming Tools', 'kittovia' ); ?></a></li>
				</ul>
			</div>

			<div class="kt-footer-col">
				<h4 class="kt-footer-heading"><?php esc_html_e( 'Customer Care', 'kittovia' ); ?></h4>
				<ul class="kt-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/#promises' ) ); ?>"><?php esc_html_e( '30-Day Nap Guarantee', 'kittovia' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#promises' ) ); ?>"><?php esc_html_e( 'Track Your Order', 'kittovia' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#promises' ) ); ?>"><?php esc_html_e( 'Shipping & Returns', 'kittovia' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#promises' ) ); ?>"><?php esc_html_e( 'Feline Sizing Guide', 'kittovia' ); ?></a></li>
				</ul>
			</div>

			<div class="kt-footer-col">
				<h4 class="kt-footer-heading"><?php esc_html_e( 'Promises', 'kittovia' ); ?></h4>
				<ul class="kt-footer-promises">
					<li><?php kittovia_svg( 'check', array( 'width' => 16, 'height' => 16 ) ); ?> <?php esc_html_e( 'Whisker-fatigue safe', 'kittovia' ); ?></li>
					<li><?php kittovia_svg( 'check', array( 'width' => 16, 'height' => 16 ) ); ?> <?php esc_html_e( '100% Non-toxic materials', 'kittovia' ); ?></li>
					<li><?php kittovia_svg( 'check', array( 'width' => 16, 'height' => 16 ) ); ?> <?php esc_html_e( 'Free delivery over £35', 'kittovia' ); ?></li>
				</ul>
			</div>
		</div>

		<!-- Giant kittovia wordmark -->
		<div class="kt-giant-wordmark-wrap" aria-hidden="true">
			<span class="kt-giant-wordmark">kittovia</span>
		</div>

		<!-- Bottom copyright bar -->
		<div class="kt-footer-bottom">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Kittovia Ltd. <?php esc_html_e( 'All rights reserved. Designed for cats with character.', 'kittovia' ); ?></p>
			<div class="kt-payment-icons">
				<span class="kt-pay-pill">Apple Pay</span>
				<span class="kt-pay-pill">Google Pay</span>
				<span class="kt-pay-pill">Visa</span>
				<span class="kt-pay-pill">Mastercard</span>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
