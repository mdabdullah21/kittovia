<?php
/**
 * Kittovia Standalone Product Template
 * Renders complete single product experience with zero plugin dependencies
 *
 * @package Kittovia
 */

get_header();

// Get demo or post data
$product_id   = get_the_ID();
$title        = get_the_title() ? get_the_title() : 'Marshmallow Cloud Donut Bed';
$price        = '£34.00';
$regular_price = '£42.00';
$image        = has_post_thumbnail() ? get_the_post_thumbnail_url( $product_id, 'large' ) : get_template_directory_uri() . '/assets/images/product-1.webp';
?>

<main id="primary" class="site-main kt-product-page-wrap">
	<div class="kt-container">
		
		<!-- Breadcrumbs -->
		<nav class="kt-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kittovia' ); ?>" style="margin-bottom: 24px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="font-weight: 700; color: var(--kt-ink);"><?php esc_html_e( 'Home', 'kittovia' ); ?></a>
			<span style="margin: 0 8px; color: var(--kt-tangerine);">✦</span>
			<a href="<?php echo esc_url( home_url( '/#categories' ) ); ?>" style="font-weight: 700; color: var(--kt-ink);"><?php esc_html_e( 'Sleep & Nap', 'kittovia' ); ?></a>
			<span style="margin: 0 8px; color: var(--kt-tangerine);">✦</span>
			<span style="color: var(--kt-body-text);"><?php echo esc_html( $title ); ?></span>
		</nav>

		<div class="kt-product-layout">
			
			<!-- Left: Gallery -->
			<div class="kt-gallery-wrap">
				<div class="kt-main-gallery-card">
					<div class="kt-gallery-badge">
						<span class="kt-badge kt-badge-butter kt-tilt-left"><?php esc_html_e( '#1 BEST SELLER', 'kittovia' ); ?></span>
					</div>
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>" width="600" height="600" class="kt-main-gallery-img" id="kt-main-image" fetchpriority="high" />
				</div>

				<!-- Thumbnails -->
				<div class="kt-thumbs-row">
					<div class="kt-thumb-item kt-active" onclick="document.getElementById('kt-main-image').src='<?php echo esc_url( $image ); ?>';">
						<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>" width="72" height="72" />
					</div>
					<div class="kt-thumb-item" onclick="document.getElementById('kt-main-image').src='<?php echo esc_url( get_template_directory_uri() . '/assets/images/cat-nap.webp' ); ?>';">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cat-nap.webp' ); ?>" alt="Side view" width="72" height="72" />
					</div>
					<div class="kt-thumb-item" onclick="document.getElementById('kt-main-image').src='<?php echo esc_url( get_template_directory_uri() . '/assets/images/product-2.webp' ); ?>';">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/product-2.webp' ); ?>" alt="Detail view" width="72" height="72" />
					</div>
				</div>
			</div>

			<!-- Right: Details & Purchase -->
			<div class="kt-product-summary">
				<div class="kt-product-tag-wrap">
					<span class="kt-badge kt-badge-tangerine kt-tilt-right"><?php esc_html_e( 'NAP-TESTED ✦ UK DROP', 'kittovia' ); ?></span>
				</div>

				<h1 class="kt-single-product-title"><?php echo esc_html( $title ); ?></h1>

				<!-- Star summary linking to reviews -->
				<a href="#reviews-section" class="kt-rating-summary-link">
					<?php echo kittovia_render_stars( 4.9 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="kt-rating-count-link"><?php esc_html_e( '4.9 / 5.0 (148 verified reviews)', 'kittovia' ); ?></span>
				</a>

				<!-- Price -->
				<div class="kt-price-wrap">
					<span class="kt-current-price"><?php echo esc_html( $price ); ?></span>
					<span class="kt-original-price"><?php echo esc_html( $regular_price ); ?></span>
					<span class="kt-badge kt-save-badge"><?php esc_html_e( 'Save 20%', 'kittovia' ); ?></span>
				</div>

				<!-- Short Description -->
				<div class="kt-product-excerpt">
					<p><?php esc_html_e( 'Crafted with high-density orthopaedic cloud foam and ultra-soft calming fleece. Raised rim provides head and neck support, while the deep crevices satisfy natural burrowing and nesting instincts.', 'kittovia' ); ?></p>
				</div>

				<!-- Variation Swatches (Color) -->
				<div class="kt-swatches-section">
					<div class="kt-swatches-label">
						<span><?php esc_html_e( 'Selected Color', 'kittovia' ); ?>: <strong class="kt-selected-color-label"><?php esc_html_e( 'Tangerine Dream', 'kittovia' ); ?></strong></span>
						<span style="color: var(--kt-tangerine-dark); font-size: 0.85rem;"><?php esc_html_e( 'In Stock (Ready to dispatch)', 'kittovia' ); ?></span>
					</div>
					<div class="kt-swatches-group">
						<button type="button" class="kt-swatch kt-active" data-color="<?php esc_attr_e( 'Tangerine Dream', 'kittovia' ); ?>" aria-label="<?php esc_attr_e( 'Tangerine color', 'kittovia' ); ?>">
							<span class="kt-swatch-inner" style="background-color: #FF6B35;"></span>
						</button>
						<button type="button" class="kt-swatch" data-color="<?php esc_attr_e( 'Butter Cream', 'kittovia' ); ?>" aria-label="<?php esc_attr_e( 'Butter Cream color', 'kittovia' ); ?>">
							<span class="kt-swatch-inner" style="background-color: #FFD166;"></span>
						</button>
						<button type="button" class="kt-swatch" data-color="<?php esc_attr_e( 'Blush Velvet', 'kittovia' ); ?>" aria-label="<?php esc_attr_e( 'Blush Velvet color', 'kittovia' ); ?>">
							<span class="kt-swatch-inner" style="background-color: #F9DDD6;"></span>
						</button>
						<button type="button" class="kt-swatch" data-color="<?php esc_attr_e( 'Ink Night', 'kittovia' ); ?>" aria-label="<?php esc_attr_e( 'Ink Night color', 'kittovia' ); ?>">
							<span class="kt-swatch-inner" style="background-color: #1E1B2E;"></span>
						</button>
					</div>
				</div>

				<!-- Quantity Stepper & Dual Buttons -->
				<div class="kt-purchase-actions">
					<div class="kt-qty-add-row">
						<div class="kt-quantity-stepper">
							<button type="button" class="kt-qty-btn kt-qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'kittovia' ); ?>">
								<?php kittovia_svg( 'minus', array( 'width' => 14, 'height' => 14 ) ); ?>
							</button>
							<input type="number" class="kt-qty-input" value="1" min="1" max="10" aria-label="<?php esc_attr_e( 'Product quantity', 'kittovia' ); ?>" />
							<button type="button" class="kt-qty-btn kt-qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'kittovia' ); ?>">
								<?php kittovia_svg( 'plus', array( 'width' => 14, 'height' => 14 ) ); ?>
							</button>
						</div>

						<button type="button" 
							class="kt-btn kt-btn-primary kt-btn-add-to-cart kt-add-to-cart-ajax"
							data-product-id="<?php echo esc_attr( $product_id ); ?>"
							data-title="<?php echo esc_attr( $title ); ?>"
							data-price="<?php echo esc_attr( $price ); ?>"
							data-image="<?php echo esc_url( $image ); ?>">
							<span><?php esc_html_e( 'Add to Bag', 'kittovia' ); ?></span>
							<?php kittovia_svg( 'bag', array( 'width' => 18, 'height' => 18 ) ); ?>
						</button>
					</div>

					<!-- Buy It Now Button -->
					<button type="button" class="kt-btn kt-btn-ink kt-btn-buy-now" onclick="alert('Proceeding directly to express checkout...');">
						<span><?php esc_html_e( 'Buy it now', 'kittovia' ); ?></span>
						<span style="font-size: 0.85rem; opacity: 0.8; margin-left: 8px;">(Fast Express Checkout)</span>
					</button>
				</div>

				<!-- Delivery & Returns Info Box (Uses requested placeholders) -->
				<div class="kt-delivery-info-box">
					<ul class="kt-delivery-perks">
						<li>
							<span class="kt-perk-icon">🚚</span>
							<div>
								<strong><?php esc_html_e( 'Free UK Delivery over [AMOUNT]', 'kittovia' ); ?></strong>
								<p><?php esc_html_e( 'Dispatched within 24 hours. Tracked 48-hour delivery across the UK.', 'kittovia' ); ?></p>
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

		<!-- 3. REVIEWS: HORIZONTAL SCROLL-SNAP ROW & CLICKABLE STAR RATING FORM -->
		<section class="kt-product-reviews-section" id="reviews-section">
			<div class="kt-section-header">
				<span class="kt-badge kt-badge-butter kt-tilt-left"><?php esc_html_e( '✦ REAL GUARDIAN REVIEWS', 'kittovia' ); ?></span>
				<h2><?php esc_html_e( 'Loved by UK Felines', 'kittovia' ); ?></h2>
				<p><?php esc_html_e( 'Read what cat parents across Britain have to say.', 'kittovia' ); ?></p>
			</div>

			<!-- Average Rating Summary Card -->
			<div class="kt-reviews-summary-card">
				<div class="kt-score-col">
					<div class="kt-score-big">4.9</div>
					<?php echo kittovia_render_stars( 4.9 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="kt-score-sub"><?php esc_html_e( 'Based on 148 reviews', 'kittovia' ); ?></div>
				</div>

				<div class="kt-score-bars">
					<div class="kt-bar-row">
						<span>5★</span>
						<div class="kt-bar-track"><div class="kt-bar-fill" style="width: 88%;"></div></div>
						<span>88%</span>
					</div>
					<div class="kt-bar-row">
						<span>4★</span>
						<div class="kt-bar-track"><div class="kt-bar-fill" style="width: 10%;"></div></div>
						<span>10%</span>
					</div>
					<div class="kt-bar-row">
						<span>3★</span>
						<div class="kt-bar-track"><div class="kt-bar-fill" style="width: 2%;"></div></div>
						<span>2%</span>
					</div>
				</div>

				<div class="kt-score-action">
					<a href="#write-review" class="kt-btn kt-btn-primary" style="width: 100%;">
						<span><?php esc_html_e( 'Write a Review', 'kittovia' ); ?></span>
					</a>
				</div>
			</div>

			<!-- Horizontal Scroll-Snap Row -->
			<div class="kt-reviews-scroll-wrap">
				<div class="kt-reviews-nav-controls">
					<button type="button" class="kt-icon-btn kt-scroll-prev" aria-label="<?php esc_attr_e( 'Previous reviews', 'kittovia' ); ?>">
						&larr;
					</button>
					<button type="button" class="kt-icon-btn kt-scroll-next" aria-label="<?php esc_attr_e( 'Next reviews', 'kittovia' ); ?>">
						&rarr;
					</button>
				</div>

				<div class="kt-reviews-snap-row">
					<div class="kt-snap-review-card">
						<div class="kt-review-stars"><?php echo kittovia_render_stars( 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<p class="kt-review-quote">&ldquo;My British Shorthair Barnaby immediately moved into this bed. He spent 4 hours straight kneading it. The aesthetic looks like luxury home decor, not cheap plastic pet shop stuff.&rdquo;</p>
						<div class="kt-reviewer-name-row">
							<strong>Charlotte P.</strong>
							<span class="kt-verified-badge"><?php kittovia_svg( 'check', array( 'width' => 12, 'height' => 12 ) ); ?> Verified</span>
						</div>
						<span style="font-size: 0.8rem; color: #888;">London, UK</span>
					</div>

					<div class="kt-snap-review-card">
						<div class="kt-review-stars"><?php echo kittovia_render_stars( 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<p class="kt-review-quote">&ldquo;Usually my cat prefers the Amazon delivery box over the actual bed. With Kittovia, she stepped straight into the cloud cushion and fell asleep within 10 minutes. 10/10 purchase!&rdquo;</p>
						<div class="kt-reviewer-name-row">
							<strong>Liam W.</strong>
							<span class="kt-verified-badge"><?php kittovia_svg( 'check', array( 'width' => 12, 'height' => 12 ) ); ?> Verified</span>
						</div>
						<span style="font-size: 0.8rem; color: #888;">Manchester, UK</span>
					</div>

					<div class="kt-snap-review-card">
						<div class="kt-review-stars"><?php echo kittovia_render_stars( 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<p class="kt-review-quote">&ldquo;Super easy to clean! Took off the outer fleece cover and threw it in the wash at 30°C. Came out fluffy as new. Fast delivery to Edinburgh too.&rdquo;</p>
						<div class="kt-reviewer-name-row">
							<strong>Fiona M.</strong>
							<span class="kt-verified-badge"><?php kittovia_svg( 'check', array( 'width' => 12, 'height' => 12 ) ); ?> Verified</span>
						</div>
						<span style="font-size: 0.8rem; color: #888;">Edinburgh, UK</span>
					</div>

					<div class="kt-snap-review-card">
						<div class="kt-review-stars"><?php echo kittovia_render_stars( 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<p class="kt-review-quote">&ldquo;My elderly cat has arthritis in her back legs. This orthopaedic cushion gave her so much relief—she sleeps soundly without waking up stiff.&rdquo;</p>
						<div class="kt-reviewer-name-row">
							<strong>George T.</strong>
							<span class="kt-verified-badge"><?php kittovia_svg( 'check', array( 'width' => 12, 'height' => 12 ) ); ?> Verified</span>
						</div>
						<span style="font-size: 0.8rem; color: #888;">Bristol, UK</span>
					</div>
				</div>
			</div>

			<!-- Styled Review Form with Clickable Stars -->
			<div class="kt-add-review-card" id="write-review">
				<h3 style="margin-bottom: 8px;"><?php esc_html_e( 'Leave a Feline-Approved Review', 'kittovia' ); ?></h3>
				<p style="color: var(--kt-body-text); margin-bottom: 16px;"><?php esc_html_e( 'Share how your cat reacted to the new drop.', 'kittovia' ); ?></p>
				
				<form onsubmit="event.preventDefault(); alert('Thank you! Your review has been submitted for verification.');">
					<div class="kt-form-rating-stars" role="radiogroup" aria-label="<?php esc_attr_e( 'Rating', 'kittovia' ); ?>">
						<span class="kt-form-star-btn kt-selected" onclick="this.parentElement.querySelectorAll('.kt-form-star-btn').forEach((s, idx) => s.classList.toggle('kt-selected', idx <= 0));"><?php kittovia_svg( 'star', array( 'width' => 28, 'height' => 28 ) ); ?></span>
						<span class="kt-form-star-btn kt-selected" onclick="this.parentElement.querySelectorAll('.kt-form-star-btn').forEach((s, idx) => s.classList.toggle('kt-selected', idx <= 1));"><?php kittovia_svg( 'star', array( 'width' => 28, 'height' => 28 ) ); ?></span>
						<span class="kt-form-star-btn kt-selected" onclick="this.parentElement.querySelectorAll('.kt-form-star-btn').forEach((s, idx) => s.classList.toggle('kt-selected', idx <= 2));"><?php kittovia_svg( 'star', array( 'width' => 28, 'height' => 28 ) ); ?></span>
						<span class="kt-form-star-btn kt-selected" onclick="this.parentElement.querySelectorAll('.kt-form-star-btn').forEach((s, idx) => s.classList.toggle('kt-selected', idx <= 3));"><?php kittovia_svg( 'star', array( 'width' => 28, 'height' => 28 ) ); ?></span>
						<span class="kt-form-star-btn kt-selected" onclick="this.parentElement.querySelectorAll('.kt-form-star-btn').forEach((s, idx) => s.classList.toggle('kt-selected', idx <= 4));"><?php kittovia_svg( 'star', array( 'width' => 28, 'height' => 28 ) ); ?></span>
					</div>

					<div class="kt-review-form-fields">
						<input type="text" class="kt-review-input" placeholder="<?php esc_attr_e( 'Your Name and Cat\'s Name (e.g. Sarah & Oliver)', 'kittovia' ); ?>" required />
						<input type="email" class="kt-review-input" placeholder="<?php esc_attr_e( 'Your Email (kept private for order verification)', 'kittovia' ); ?>" required />
						<textarea class="kt-review-textarea" placeholder="<?php esc_attr_e( 'Tell us about the nap quality, build materials, or your cat\'s reaction...', 'kittovia' ); ?>" required></textarea>
						<button type="submit" class="kt-btn kt-btn-primary" style="width: max-content;">
							<span><?php esc_html_e( 'Submit Review', 'kittovia' ); ?></span>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 16, 'height' => 16 ) ); ?>
						</button>
					</div>
				</form>
			</div>
		</section>

		<!-- 4. "YOU MAY ALSO LIKE" RELATED PRODUCTS -->
		<section class="kt-related-section">
			<div class="kt-section-header">
				<span class="kt-badge kt-badge-tangerine"><?php esc_html_e( '✦ COMPLETE THE NOOK', 'kittovia' ); ?></span>
				<h2><?php esc_html_e( 'You May Also Like', 'kittovia' ); ?></h2>
			</div>

			<div class="kt-products-grid">
				<?php
				$related = array_slice( kittovia_get_products( 4 ), 0, 4 );
				$rc = 0;
				foreach ( $related as $rp ) :
					$rc++;
				?>
				<article class="kt-product-card kt-card kt-card-radius-<?php echo esc_attr( ( $rc % 4 ) + 1 ); ?>">
					<div class="kt-product-thumb-wrap">
						<a href="<?php echo esc_url( $rp['link'] ); ?>">
							<img src="<?php echo esc_url( $rp['image'] ); ?>" alt="<?php echo esc_attr( $rp['title'] ); ?>" width="320" height="320" loading="lazy" class="kt-product-img" />
						</a>
						<button type="button" 
							class="kt-quick-add-btn kt-add-to-cart-ajax" 
							data-product-id="<?php echo esc_attr( $rp['id'] ); ?>"
							data-title="<?php echo esc_attr( $rp['title'] ); ?>"
							data-price="<?php echo esc_attr( $rp['raw_price'] ); ?>"
							data-image="<?php echo esc_url( $rp['image'] ); ?>"
							aria-label="<?php echo sprintf( esc_attr__( 'Quick add %s', 'kittovia' ), esc_attr( $rp['title'] ) ); ?>">
							<?php kittovia_svg( 'plus', array( 'width' => 20, 'height' => 20 ) ); ?>
						</button>
					</div>
					<div class="kt-product-meta">
						<div class="kt-product-rating">
							<?php echo kittovia_render_stars( $rp['rating'], $rp['rating_count'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<h3 class="kt-product-title">
							<a href="<?php echo esc_url( $rp['link'] ); ?>"><?php echo esc_html( $rp['title'] ); ?></a>
						</h3>
						<div class="kt-product-price-row">
							<span class="kt-product-price"><?php echo wp_kses_post( $rp['price'] ); ?></span>
						</div>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</section>

	</div>
</main>

<?php
get_footer();
