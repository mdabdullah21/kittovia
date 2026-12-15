<?php
/**
 * The Front Page template
 * Renders all 12 homepage sections in exact specified order
 *
 * @package Kittovia
 */

get_header();

// Fetch Customizer settings with fallbacks
$hero_sticker   = get_theme_mod( 'kt_hero_sticker', 'New winter drop ✦' );
$hero_title     = get_theme_mod( 'kt_hero_title', 'Small joys for <span class="kt-underline-wrap">big<span class="kt-svg-underline"></span></span> personalities.' );
$hero_subtitle  = get_theme_mod( 'kt_hero_subtitle', 'Thoughtfully designed cat accessories built for play, deep sleep, and joyful routines. Nap-tested in the UK.' );
$hero_cta_text  = get_theme_mod( 'kt_hero_cta_text', 'Shop The Collection' );
$hero_cta_url   = get_theme_mod( 'kt_hero_cta_url', '#bestsellers' );
$hero_image     = get_theme_mod( 'kt_hero_image', '' );
if ( empty( $hero_image ) ) {
	$hero_image = get_template_directory_uri() . '/assets/images/hero-cat.webp';
}
$hero_card_note = get_theme_mod( 'kt_hero_card_note', 'nap-tested, obviously' );

$marquee_band   = get_theme_mod( 'kt_marquee_band_text', 'PLAY ✦ NAP ✦ PURR ✦ REPEAT ✦ PLAY ✦ NAP ✦ PURR ✦ REPEAT' );

$spotlight1_tag   = get_theme_mod( 'kt_spotlight1_tag', '01 / SLEEP ARCHITECTURE' );
$spotlight1_title = get_theme_mod( 'kt_spotlight1_title', 'Engineered for the 16-Hour Slumber' );
$spotlight1_desc  = get_theme_mod( 'kt_spotlight1_desc', 'Cats spend two-thirds of their lives in sleep. Our marshmallow donut beds feature dual-density orthopaedic foam that supports spines, relieves joint tension, and creates a secure perimeter.' );
$spotlight1_cta   = get_theme_mod( 'kt_spotlight1_cta_text', 'Explore Sleep Gear' );
$spotlight1_url   = get_theme_mod( 'kt_spotlight1_cta_url', '#categories' );
$spotlight1_img   = get_theme_mod( 'kt_spotlight1_image', '' );
if ( empty( $spotlight1_img ) ) {
	$spotlight1_img = get_template_directory_uri() . '/assets/images/spotlight-1.webp';
}

$spotlight2_tag   = get_theme_mod( 'kt_spotlight2_tag', '02 / PLAY & MENTAL STIMULATION' );
$spotlight2_title = get_theme_mod( 'kt_spotlight2_title', 'Quiet Zoomies, Maximum Joy' );
$spotlight2_desc  = get_theme_mod( 'kt_spotlight2_desc', 'Indoor felines need instinctual hunting triggers. We build toys with real bird sounds, natural feathers, and whisper-quiet motors so 3 AM play sessions bring joy without sleepless human nights.' );
$spotlight2_cta   = get_theme_mod( 'kt_spotlight2_cta_text', 'Discover Play Essentials' );
$spotlight2_url   = get_theme_mod( 'kt_spotlight2_cta_url', '#categories' );
$spotlight2_img   = get_theme_mod( 'kt_spotlight2_image', '' );
if ( empty( $spotlight2_img ) ) {
	$spotlight2_img = get_template_directory_uri() . '/assets/images/spotlight-2.webp';
}

$parallax_heading = get_theme_mod( 'kt_parallax_heading', 'Made for the way cats really live.' );
$parallax_sub     = get_theme_mod( 'kt_parallax_subheading', 'Durable materials. Playful aesthetics. Whisker-safe comfort.' );
$parallax_img     = get_theme_mod( 'kt_parallax_image', '' );
if ( empty( $parallax_img ) ) {
	$parallax_img = get_template_directory_uri() . '/assets/images/parallax-banner.webp';
}

$founder_note  = get_theme_mod( 'kt_founder_note', 'We founded Kittovia because high-street pet shops felt boring and mass-produced. Cats have distinct quirks, royal moods, and big souls. Every item we design is tested by our own rescued cats—if they do not genuinely purr or curl up within 10 minutes, we discard the prototype.' );
$founder_name  = get_theme_mod( 'kt_founder_name', '[Your name], Founder of Kittovia' );

$promise1_t = get_theme_mod( 'kt_promise1_title', 'Whisker-Safe Guarantee' );
$promise1_d = get_theme_mod( 'kt_promise1_desc', 'Wide, shallow bowls and open tunnels that eliminate sensory stress for delicate whiskers.' );
$promise2_t = get_theme_mod( 'kt_promise2_title', 'Chew-Safe & Non-Toxic' );
$promise2_d = get_theme_mod( 'kt_promise2_desc', 'Zero harsh chemical glues, BPA, or lead. Only certified food-grade ceramic, natural wool, and organic catnip.' );
$promise3_t = get_theme_mod( 'kt_promise3_title', '[X]-Day Nap Trial' );
$promise3_d = get_theme_mod( 'kt_promise3_desc', 'If your cat decides they prefer the cardboard shipping box, simply return the product for a full refund.' );
?>

<main id="primary" class="site-main">

	<!-- 3. HERO SECTION -->
	<section class="kt-hero-section">
		<div class="kt-container">
			<div class="kt-hero-grid">
				<!-- Hero Copy -->
				<div class="kt-hero-content">
					<div class="kt-hero-badge-wrap">
						<span class="kt-badge kt-badge-tangerine kt-tilt-left"><?php echo esc_html( $hero_sticker ); ?></span>
					</div>

					<h1 class="kt-hero-headline">
						<?php echo wp_kses_post( $hero_title ); ?>
					</h1>

					<p class="kt-hero-description">
						<?php echo esc_html( $hero_subtitle ); ?>
					</p>

					<div class="kt-hero-actions">
						<a href="<?php echo esc_url( $hero_cta_url ); ?>" class="kt-btn kt-btn-primary">
							<span><?php echo esc_html( $hero_cta_text ); ?></span>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 18, 'height' => 18 ) ); ?>
						</a>
						<a href="#categories" class="kt-btn kt-btn-white">
							<span><?php esc_html_e( 'Mood Bento Grid', 'kittovia' ); ?></span>
						</a>
					</div>

					<!-- Trust pill -->
					<div class="kt-hero-trust">
						<div class="kt-avatars" aria-hidden="true">
							<span>🐱</span>
							<span>🐾</span>
							<span>😻</span>
						</div>
						<div class="kt-trust-text">
							<strong><?php esc_html_e( '4,800+ UK Felines', 'kittovia' ); ?></strong>
							<span><?php esc_html_e( 'happily snoozing & playing', 'kittovia' ); ?></span>
						</div>
					</div>
				</div>

				<!-- Hero Visual: Organic Blob + Sticker + Floating Card + Caveat Note -->
				<div class="kt-hero-visual-col">
					<div class="kt-hero-blob-wrap">
						<!-- Organic Blob Container with Image -->
						<div class="kt-blob-frame">
							<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'Kittovia happy cat', 'kittovia' ); ?>" width="580" height="580" fetchpriority="high" class="kt-blob-img" />
						</div>

						<!-- Rotated Sticker -->
						<div class="kt-floating-sticker kt-tilt-right" aria-hidden="true">
							<span class="kt-sticker-inner">
								<span class="kt-sticker-star">✦</span>
								<?php esc_html_e( '100% Cat Approved', 'kittovia' ); ?>
							</span>
						</div>

						<!-- Floating Best-Seller Card -->
						<div class="kt-floating-card kt-card">
							<div class="kt-floating-card-img">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/product-1.webp' ); ?>" alt="<?php esc_attr_e( 'Cloud Donut Bed', 'kittovia' ); ?>" width="64" height="64" />
							</div>
							<div class="kt-floating-card-details">
								<div class="kt-floating-badge"><?php esc_html_e( '#1 BEST SELLER', 'kittovia' ); ?></div>
								<h4><?php esc_html_e( 'Marshmallow Donut Bed', 'kittovia' ); ?></h4>
								<span class="kt-floating-price">£34.00</span>
							</div>
						</div>

						<!-- Caveat Handwritten Note with arrow -->
						<div class="kt-caveat-annotation" aria-hidden="true">
							<span class="kt-handwritten"><?php echo esc_html( $hero_card_note ); ?></span>
							<svg class="kt-hand-arrow" viewBox="0 0 45 35" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
								<path d="M5 25 C15 5, 30 5, 40 18"/>
								<path d="M33 18 L40 18 L41 11"/>
							</svg>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. BIG TANGERINE MARQUEE BAND -->
	<section class="kt-tangerine-marquee" aria-label="<?php esc_attr_e( 'Brand Mantra', 'kittovia' ); ?>">
		<div class="kt-marquee-track">
			<div class="kt-marquee-content">
				<span><?php echo esc_html( $marquee_band ); ?></span>
				<span><?php echo esc_html( $marquee_band ); ?></span>
				<span><?php echo esc_html( $marquee_band ); ?></span>
				<span><?php echo esc_html( $marquee_band ); ?></span>
			</div>
		</div>
	</section>

	<!-- 5. "WHAT'S YOUR CAT IN THE MOOD FOR?" BENTO GRID -->
	<section class="kt-section kt-bento-section" id="categories">
		<div class="kt-container">
			<div class="kt-section-header">
				<span class="kt-badge kt-badge-butter kt-tilt-left"><?php esc_html_e( '✦ MOOD EXPLORER', 'kittovia' ); ?></span>
				<h2><?php esc_html_e( "What's your cat in the mood for?", 'kittovia' ); ?></h2>
				<p><?php esc_html_e( 'Every feline shifts between high-voltage hunter and marshmallow loafer. Pick their current vibe.', 'kittovia' ); ?></p>
			</div>

			<div class="kt-bento-grid">
				<!-- Bento Item 1: PLAY (Large) -->
				<a href="#bestsellers" class="kt-bento-card kt-bento-play kt-bento-span-2">
					<div class="kt-bento-content">
						<span class="kt-badge kt-badge-ink"><?php esc_html_e( '01 / ENERGY', 'kittovia' ); ?></span>
						<h3><?php esc_html_e( 'PLAY', 'kittovia' ); ?></h3>
						<p><?php esc_html_e( 'Whisper-quiet laser chasers, interactive feather wands, and organic catnip kickers for 3 AM zoomies.', 'kittovia' ); ?></p>
						<span class="kt-bento-link-text">
							<?php esc_html_e( 'Explore Play Gear', 'kittovia' ); ?>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 16, 'height' => 16 ) ); ?>
						</span>
					</div>
					<div class="kt-bento-image-wrap">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cat-play.webp' ); ?>" alt="<?php esc_attr_e( 'Cat playing', 'kittovia' ); ?>" width="340" height="340" loading="lazy" />
					</div>
				</a>

				<!-- Bento Item 2: NAP -->
				<a href="#bestsellers" class="kt-bento-card kt-bento-nap">
					<div class="kt-bento-content">
						<span class="kt-badge kt-badge-butter"><?php esc_html_e( '02 / SNOOZE', 'kittovia' ); ?></span>
						<h3><?php esc_html_e( 'NAP', 'kittovia' ); ?></h3>
						<p><?php esc_html_e( 'Cloud donut beds, plush sleeping caves & radiator hammocks.', 'kittovia' ); ?></p>
						<span class="kt-bento-link-text">
							<?php esc_html_e( 'View Beds', 'kittovia' ); ?>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 16, 'height' => 16 ) ); ?>
						</span>
					</div>
					<div class="kt-bento-image-wrap">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cat-nap.webp' ); ?>" alt="<?php esc_attr_e( 'Cat napping', 'kittovia' ); ?>" width="260" height="260" loading="lazy" />
					</div>
				</a>

				<!-- Bento Item 3: SNACK -->
				<a href="#bestsellers" class="kt-bento-card kt-bento-snack">
					<div class="kt-bento-content">
						<span class="kt-badge kt-badge-blush"><?php esc_html_e( '03 / FEAST', 'kittovia' ); ?></span>
						<h3><?php esc_html_e( 'SNACK', 'kittovia' ); ?></h3>
						<p><?php esc_html_e( 'Whisker-safe shallow ceramic bowls & silent water fountains.', 'kittovia' ); ?></p>
						<span class="kt-bento-link-text">
							<?php esc_html_e( 'View Bowls', 'kittovia' ); ?>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 16, 'height' => 16 ) ); ?>
						</span>
					</div>
					<div class="kt-bento-image-wrap">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cat-snack.webp' ); ?>" alt="<?php esc_attr_e( 'Cat snacking', 'kittovia' ); ?>" width="260" height="260" loading="lazy" />
					</div>
				</a>

				<!-- Bento Item 4: GROOM (Wide) -->
				<a href="#bestsellers" class="kt-bento-card kt-bento-groom kt-bento-span-2">
					<div class="kt-bento-content">
						<span class="kt-badge kt-badge-lilac"><?php esc_html_e( '04 / SPA', 'kittovia' ); ?></span>
						<h3><?php esc_html_e( 'GROOM', 'kittovia' ); ?></h3>
						<p><?php esc_html_e( 'Self-cleaning slicker brushes, deshedding combs, and claw-friendly sisal scratchers that save your sofa.', 'kittovia' ); ?></p>
						<span class="kt-bento-link-text">
							<?php esc_html_e( 'Explore Grooming', 'kittovia' ); ?>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 16, 'height' => 16 ) ); ?>
						</span>
					</div>
					<div class="kt-bento-image-wrap">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cat-groom.webp' ); ?>" alt="<?php esc_attr_e( 'Cat grooming', 'kittovia' ); ?>" width="340" height="340" loading="lazy" />
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- 6. BEST SELLERS SECTION (8 Products) -->
	<section class="kt-section kt-bestsellers-section" id="bestsellers">
		<div class="kt-container">
			<div class="kt-section-header">
				<span class="kt-badge kt-badge-tangerine kt-tilt-right"><?php esc_html_e( '✦ COMMUNITY FAVOURITES', 'kittovia' ); ?></span>
				<h2><?php esc_html_e( 'Feline-Tested Best Sellers', 'kittovia' ); ?></h2>
				<p><?php esc_html_e( 'Our most coveted pieces, loved by thousands of cats across the United Kingdom.', 'kittovia' ); ?></p>
			</div>

			<div class="kt-products-grid">
				<?php
				$products = kittovia_get_products( 8 );
				$counter = 0;
				foreach ( $products as $product ) :
					$counter++;
					// Varied corner radius for playful personality
					$radius_class = 'kt-card-radius-' . ( ( $counter % 4 ) + 1 );
				?>
				<article class="kt-product-card kt-card <?php echo esc_attr( $radius_class ); ?>">
					<!-- Top Tilted Tag -->
					<?php if ( ! empty( $product['tag'] ) ) : ?>
						<div class="kt-product-badge-wrap">
							<span class="kt-badge kt-badge-<?php echo esc_attr( $product['tag_color'] ); ?> <?php echo ( $counter % 2 === 0 ) ? 'kt-tilt-left' : 'kt-tilt-right'; ?>">
								<?php echo esc_html( $product['tag'] ); ?>
							</span>
						</div>
					<?php endif; ?>

					<!-- Product Image -->
					<div class="kt-product-thumb-wrap">
						<a href="<?php echo esc_url( $product['link'] ); ?>" class="kt-product-img-link">
							<img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['title'] ); ?>" width="380" height="380" loading="lazy" class="kt-product-img" />
						</a>
						
						<!-- AJAX Quick Add Button "+" -->
						<button type="button" 
							class="kt-quick-add-btn kt-add-to-cart-ajax" 
							data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
							data-title="<?php echo esc_attr( $product['title'] ); ?>"
							data-price="<?php echo esc_attr( $product['raw_price'] ); ?>"
							data-image="<?php echo esc_url( $product['image'] ); ?>"
							aria-label="<?php echo sprintf( esc_attr__( 'Quick add %s to bag', 'kittovia' ), esc_attr( $product['title'] ) ); ?>">
							<?php kittovia_svg( 'plus', array( 'width' => 20, 'height' => 20 ) ); ?>
						</button>
					</div>

					<!-- Product Details -->
					<div class="kt-product-meta">
						<div class="kt-product-rating">
							<?php echo kittovia_render_stars( $product['rating'], $product['rating_count'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<h3 class="kt-product-title">
							<a href="<?php echo esc_url( $product['link'] ); ?>"><?php echo esc_html( $product['title'] ); ?></a>
						</h3>
						<div class="kt-product-price-row">
							<span class="kt-product-price"><?php echo wp_kses_post( $product['price'] ); ?></span>
							<span class="kt-delivery-pill"><?php esc_html_e( 'UK Fast Dispatch', 'kittovia' ); ?></span>
						</div>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 7. TWO SPOTLIGHT SECTIONS (01 / 02) -->
	<section class="kt-spotlights-wrap" id="spotlights">
		<!-- Spotlight 01 -->
		<div class="kt-spotlight kt-spotlight-1">
			<div class="kt-container">
				<div class="kt-spotlight-grid">
					<div class="kt-spotlight-visual">
						<div class="kt-spotlight-img-frame kt-tilt-left">
							<img src="<?php echo esc_url( $spotlight1_img ); ?>" alt="<?php echo esc_attr( $spotlight1_title ); ?>" width="520" height="420" loading="lazy" />
							<div class="kt-spotlight-floater kt-badge kt-badge-butter">
								<span>💤 <?php esc_html_e( 'Dual Orthopaedic Layer', 'kittovia' ); ?></span>
							</div>
						</div>
					</div>
					<div class="kt-spotlight-copy">
						<span class="kt-badge kt-badge-ink"><?php echo esc_html( $spotlight1_tag ); ?></span>
						<h2><?php echo esc_html( $spotlight1_title ); ?></h2>
						<p><?php echo esc_html( $spotlight1_desc ); ?></p>
						<a href="<?php echo esc_url( $spotlight1_url ); ?>" class="kt-btn kt-btn-primary">
							<span><?php echo esc_html( $spotlight1_cta ); ?></span>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 18, 'height' => 18 ) ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>

		<!-- Spotlight 02 -->
		<div class="kt-spotlight kt-spotlight-2">
			<div class="kt-container">
				<div class="kt-spotlight-grid kt-spotlight-reverse">
					<div class="kt-spotlight-visual">
						<div class="kt-spotlight-img-frame kt-tilt-right">
							<img src="<?php echo esc_url( $spotlight2_img ); ?>" alt="<?php echo esc_attr( $spotlight2_title ); ?>" width="520" height="420" loading="lazy" />
							<div class="kt-spotlight-floater kt-badge kt-badge-blush">
								<span>🪶 <?php esc_html_e( 'Natural Prey Instincts', 'kittovia' ); ?></span>
							</div>
						</div>
					</div>
					<div class="kt-spotlight-copy">
						<span class="kt-badge kt-badge-tangerine"><?php echo esc_html( $spotlight2_tag ); ?></span>
						<h2><?php echo esc_html( $spotlight2_title ); ?></h2>
						<p><?php echo esc_html( $spotlight2_desc ); ?></p>
						<a href="<?php echo esc_url( $spotlight2_url ); ?>" class="kt-btn kt-btn-ink">
							<span><?php echo esc_html( $spotlight2_cta ); ?></span>
							<?php kittovia_svg( 'arrow-right', array( 'width' => 18, 'height' => 18 ) ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 8. PARALLAX BANNER -->
	<section class="kt-parallax-banner" style="background-image: url('<?php echo esc_url( $parallax_img ); ?>');" role="img" aria-label="<?php echo esc_attr( $parallax_heading ); ?>">
		<div class="kt-parallax-overlay"></div>
		<div class="kt-container">
			<div class="kt-parallax-card kt-card">
				<span class="kt-badge kt-badge-butter kt-tilt-left"><?php esc_html_e( '✦ THE KITTOVIA ETHOS', 'kittovia' ); ?></span>
				<h2><?php echo esc_html( $parallax_heading ); ?></h2>
				<p><?php echo esc_html( $parallax_sub ); ?></p>
				<a href="#bestsellers" class="kt-btn kt-btn-primary">
					<span><?php esc_html_e( 'Shop The Lifestyle', 'kittovia' ); ?></span>
					<?php kittovia_svg( 'arrow-right', array( 'width' => 18, 'height' => 18 ) ); ?>
				</a>
			</div>
		</div>
	</section>

	<!-- 9. REVIEWS (Taped-note cards, Real WooCommerce product reviews 4★+) -->
	<?php
	$reviews_badge      = get_theme_mod( 'kt_reviews_badge', '✦ REAL GUARDIAN EXPERIENCES' );
	$reviews_heading    = get_theme_mod( 'kt_reviews_heading', 'Nap-Tested & Human-Approved' );
	$reviews_subheading = get_theme_mod( 'kt_reviews_subheading', 'Verified reviews from loving cat guardians who elevated their feline homes.' );
	$real_reviews       = kittovia_get_real_reviews( 3 );
	if ( ! empty( $real_reviews ) ) :
	?>
	<section class="kt-section kt-reviews-section" id="reviews">
		<div class="kt-container">
			<div class="kt-section-header">
				<span class="kt-badge kt-badge-blush kt-tilt-left"><?php echo esc_html( $reviews_badge ); ?></span>
				<h2><?php echo esc_html( $reviews_heading ); ?></h2>
				<p><?php echo esc_html( $reviews_subheading ); ?></p>
			</div>

			<div class="kt-taped-reviews-grid">
				<?php
				$rotations = array( 'kt-tilt-left', 'kt-tilt-neutral', 'kt-tilt-right' );
				$idx = 0;
				foreach ( $real_reviews as $rev ) :
					$tilt = $rotations[ $idx % 3 ];
					$idx++;
				?>
				<div class="kt-taped-card-wrap <?php echo esc_attr( $tilt ); ?>">
					<!-- Washi tape at top -->
					<div class="kt-tape" aria-hidden="true">
						<?php kittovia_svg( 'tape' ); ?>
					</div>

					<div class="kt-taped-card kt-card">
						<div class="kt-review-stars">
							<?php echo kittovia_render_stars( $rev['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<p class="kt-review-quote">
							&ldquo;<?php echo esc_html( wp_trim_words( $rev['content'], 28 ) ); ?>&rdquo;
						</p>

						<div class="kt-reviewer-meta">
							<div class="kt-reviewer-name-row">
								<strong><?php echo esc_html( $rev['author'] ); ?></strong>
								<?php if ( ! empty( $rev['verified'] ) ) : ?>
									<span class="kt-verified-badge" title="<?php esc_attr_e( 'Verified Buyer', 'kittovia' ); ?>">
										<?php kittovia_svg( 'check', array( 'width' => 12, 'height' => 12 ) ); ?> <?php esc_html_e( 'Verified', 'kittovia' ); ?>
									</span>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $rev['product_name'] ) ) : ?>
								<a href="<?php echo esc_url( $rev['product_url'] ); ?>" class="kt-review-product-tag">
									<?php echo esc_html( $rev['product_name'] ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; // End reviews check ?>

	<!-- 10. FOUNDER NOTE + 3 PROMISES -->
	<section class="kt-section kt-founder-section" id="promises">
		<div class="kt-container">
			<div class="kt-founder-grid">
				<!-- Founder Note (Lined Paper + Caveat Handwritten) -->
				<div class="kt-lined-paper-card kt-card kt-tilt-left">
					<div class="kt-paper-header">
						<span class="kt-badge kt-badge-ink"><?php esc_html_e( 'FOUNDER DISPATCH', 'kittovia' ); ?></span>
						<span class="kt-paper-date"><?php echo esc_html( date( 'F Y' ) ); ?></span>
					</div>

					<div class="kt-lined-lines">
						<p class="kt-handwritten kt-founder-text">
							&ldquo;<?php echo esc_html( $founder_note ); ?>&rdquo;
						</p>
					</div>

					<div class="kt-paper-signoff">
						<span class="kt-handwritten kt-signature"><?php echo esc_html( $founder_name ); ?></span>
						<div class="kt-paper-paw-seal" aria-hidden="true">
							<?php kittovia_svg( 'paw', array( 'width' => 28, 'height' => 28 ) ); ?>
						</div>
					</div>
				</div>

				<!-- 3 Promises -->
				<div class="kt-promises-column">
					<div class="kt-promises-header">
						<span class="kt-badge kt-badge-butter"><?php esc_html_e( 'OUR STANDARDS', 'kittovia' ); ?></span>
						<h2><?php esc_html_e( '3 Promises to You & Your Cat', 'kittovia' ); ?></h2>
					</div>

					<div class="kt-promise-card kt-card">
						<div class="kt-promise-icon kt-bg-butter" aria-hidden="true">
							<span>🐾</span>
						</div>
						<div class="kt-promise-info">
							<h4><?php echo esc_html( $promise1_t ); ?></h4>
							<p><?php echo esc_html( $promise1_d ); ?></p>
						</div>
					</div>

					<div class="kt-promise-card kt-card">
						<div class="kt-promise-icon kt-bg-blush" aria-hidden="true">
							<span>🌿</span>
						</div>
						<div class="kt-promise-info">
							<h4><?php echo esc_html( $promise2_t ); ?></h4>
							<p><?php echo esc_html( $promise2_d ); ?></p>
						</div>
					</div>

					<div class="kt-promise-card kt-card">
						<div class="kt-promise-icon kt-bg-lilac" aria-hidden="true">
							<span>📦</span>
						</div>
						<div class="kt-promise-info">
							<h4><?php echo esc_html( $promise3_t ); ?></h4>
							<p><?php echo esc_html( $promise3_d ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
