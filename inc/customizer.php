<?php
/**
 * Kittovia Theme Customizer
 * Allows live visual editing of texts, images, spotlights, reviews, and founder notes
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kittovia_customize_register( $wp_customize ) {

	// Main Kittovia Theme Panel
	$wp_customize->add_panel( 'kittovia_theme_options', array(
		'title'       => __( 'Kittovia Store Settings', 'kittovia' ),
		'description' => __( 'Customize all homepage texts, images, spotlights, reviews, and banners visually.', 'kittovia' ),
		'priority'    => 25,
	) );

	// ==========================================
	// Section: Announcement Bar
	// ==========================================
	$wp_customize->add_section( 'kittovia_announcement_section', array(
		'title'    => __( '1. Announcement Bar', 'kittovia' ),
		'panel'    => 'kittovia_theme_options',
		'priority' => 10,
	) );

	$wp_customize->add_setting( 'kt_announcement_enabled', array(
		'default'           => true,
		'sanitize_callback' => 'kittovia_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'kt_announcement_enabled', array(
		'label'    => __( 'Show Announcement Bar', 'kittovia' ),
		'section'  => 'kittovia_announcement_section',
		'type'     => 'checkbox',
	) );

	$wp_customize->add_setting( 'kt_announcement_text', array(
		'default'           => '✦ FREE UK DELIVERY OVER £35 ✦ 30-DAY NAP GUARANTEE ✦ PREMIUM FELINE ACCESSORIES ✦ DISPATCHED IN 24H ✦',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kt_announcement_text', array(
		'label'    => __( 'Announcement Text', 'kittovia' ),
		'section'  => 'kittovia_announcement_section',
		'type'     => 'text',
	) );

	// ==========================================
	// Section: Hero
	// ==========================================
	$wp_customize->add_section( 'kittovia_hero_section', array(
		'title'    => __( '2. Hero Section', 'kittovia' ),
		'panel'    => 'kittovia_theme_options',
		'priority' => 20,
	) );

	$wp_customize->add_setting( 'kt_hero_sticker', array(
		'default'           => 'New winter drop ✦',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_hero_sticker', array(
		'label'   => __( 'Hero Sticker Tag', 'kittovia' ),
		'section' => 'kittovia_hero_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_hero_title', array(
		'default'           => 'Small joys for <span class="kt-underline-wrap">big<span class="kt-svg-underline"></span></span> personalities.',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'kt_hero_title', array(
		'label'       => __( 'Hero Headline (HTML allowed)', 'kittovia' ),
		'description' => __( 'Wrap the word to underline in <span class="kt-underline-wrap">big<span class="kt-svg-underline"></span></span>', 'kittovia' ),
		'section'     => 'kittovia_hero_section',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'kt_hero_subtitle', array(
		'default'           => 'Thoughtfully designed cat accessories built for play, deep sleep, and joyful routines. Nap-tested in the UK.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_hero_subtitle', array(
		'label'   => __( 'Hero Subtitle', 'kittovia' ),
		'section' => 'kittovia_hero_section',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'kt_hero_cta_text', array(
		'default'           => 'Shop The Collection',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_hero_cta_text', array(
		'label'   => __( 'Primary CTA Button Text', 'kittovia' ),
		'section' => 'kittovia_hero_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_hero_cta_url', array(
		'default'           => '#bestsellers',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'kt_hero_cta_url', array(
		'label'   => __( 'Primary CTA Button URL', 'kittovia' ),
		'section' => 'kittovia_hero_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_hero_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'kt_hero_image', array(
		'label'       => __( 'Hero Main Cat Image', 'kittovia' ),
		'description' => __( 'Appears inside the organic blob container.', 'kittovia' ),
		'section'     => 'kittovia_hero_section',
	) ) );

	$wp_customize->add_setting( 'kt_hero_card_note', array(
		'default'           => 'nap-tested, obviously',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_hero_card_note', array(
		'label'   => __( 'Handwritten Caveat Note', 'kittovia' ),
		'section' => 'kittovia_hero_section',
		'type'    => 'text',
	) );

	// ==========================================
	// Section: Tangerine Marquee Band
	// ==========================================
	$wp_customize->add_section( 'kittovia_marquee_section', array(
		'title'    => __( '3. Tangerine Marquee Band', 'kittovia' ),
		'panel'    => 'kittovia_theme_options',
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'kt_marquee_band_text', array(
		'default'           => 'PLAY ✦ NAP ✦ PURR ✦ REPEAT ✦ PLAY ✦ NAP ✦ PURR ✦ REPEAT',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_marquee_band_text', array(
		'label'   => __( 'Marquee Text', 'kittovia' ),
		'section' => 'kittovia_marquee_section',
		'type'    => 'text',
	) );

	// ==========================================
	// Section: Spotlights (01 & 02)
	// ==========================================
	$wp_customize->add_section( 'kittovia_spotlights_section', array(
		'title'    => __( '4. Spotlight Sections (01 & 02)', 'kittovia' ),
		'panel'    => 'kittovia_theme_options',
		'priority' => 40,
	) );

	// Spotlight 01
	$wp_customize->add_setting( 'kt_spotlight1_tag', array(
		'default'           => '01 / SLEEP ARCHITECTURE',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_spotlight1_tag', array(
		'label'   => __( 'Spotlight 01 Tag', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight1_title', array(
		'default'           => 'Engineered for the 16-Hour Slumber',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_spotlight1_title', array(
		'label'   => __( 'Spotlight 01 Heading', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight1_desc', array(
		'default'           => 'Cats spend two-thirds of their lives in sleep. Our marshmallow donut beds feature dual-density orthopaedic foam that supports spines, relieves joint tension, and creates a secure perimeter.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'kt_spotlight1_desc', array(
		'label'   => __( 'Spotlight 01 Description', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'kt_spotlight1_cta_text', array(
		'default'           => 'Explore Sleep Gear',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_spotlight1_cta_text', array(
		'label'   => __( 'Spotlight 01 CTA Text', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight1_cta_url', array(
		'default'           => '#categories',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'kt_spotlight1_cta_url', array(
		'label'   => __( 'Spotlight 01 CTA Link', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight1_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'kt_spotlight1_image', array(
		'label'   => __( 'Spotlight 01 Image', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
	) ) );

	// Spotlight 02
	$wp_customize->add_setting( 'kt_spotlight2_tag', array(
		'default'           => '02 / PLAY & MENTAL STIMULATION',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_spotlight2_tag', array(
		'label'   => __( 'Spotlight 02 Tag', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight2_title', array(
		'default'           => 'Quiet Zoomies, Maximum Joy',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_spotlight2_title', array(
		'label'   => __( 'Spotlight 02 Heading', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight2_desc', array(
		'default'           => 'Indoor felines need instinctual hunting triggers. We build toys with real bird sounds, natural feathers, and whisper-quiet motors so 3 AM play sessions bring joy without sleepless human nights.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'kt_spotlight2_desc', array(
		'label'   => __( 'Spotlight 02 Description', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'kt_spotlight2_cta_text', array(
		'default'           => 'Discover Play Essentials',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_spotlight2_cta_text', array(
		'label'   => __( 'Spotlight 02 CTA Text', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight2_cta_url', array(
		'default'           => '#categories',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'kt_spotlight2_cta_url', array(
		'label'   => __( 'Spotlight 02 CTA Link', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_spotlight2_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'kt_spotlight2_image', array(
		'label'   => __( 'Spotlight 02 Image', 'kittovia' ),
		'section' => 'kittovia_spotlights_section',
	) ) );

	// ==========================================
	// Section: Parallax Banner
	// ==========================================
	$wp_customize->add_section( 'kittovia_parallax_section', array(
		'title'    => __( '5. Parallax Banner', 'kittovia' ),
		'panel'    => 'kittovia_theme_options',
		'priority' => 50,
	) );

	$wp_customize->add_setting( 'kt_parallax_heading', array(
		'default'           => 'Made for the way cats really live.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_parallax_heading', array(
		'label'   => __( 'Banner Heading', 'kittovia' ),
		'section' => 'kittovia_parallax_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_parallax_subheading', array(
		'default'           => 'Durable materials. Playful aesthetics. Whisker-safe comfort.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_parallax_subheading', array(
		'label'   => __( 'Banner Subheading', 'kittovia' ),
		'section' => 'kittovia_parallax_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_parallax_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'kt_parallax_image', array(
		'label'   => __( 'Banner Background Image', 'kittovia' ),
		'section' => 'kittovia_parallax_section',
	) ) );

	// ==========================================
	// Section: Reviews & Testimonials
	// ==========================================
	$wp_customize->add_section( 'kittovia_reviews_section', array(
		'title'    => __( '6. Reviews & Testimonials', 'kittovia' ),
		'panel'    => 'kittovia_theme_options',
		'priority' => 55,
	) );

	$wp_customize->add_setting( 'kt_reviews_badge', array(
		'default'           => '✦ REAL GUARDIAN EXPERIENCES',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_reviews_badge', array(
		'label'   => __( 'Section Badge Text', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_reviews_heading', array(
		'default'           => 'Nap-Tested & Human-Approved',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_reviews_heading', array(
		'label'   => __( 'Section Heading', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_reviews_subheading', array(
		'default'           => 'Verified reviews from loving cat guardians who elevated their feline homes.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_reviews_subheading', array(
		'label'   => __( 'Section Subheading', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_review1_author', array(
		'default'           => 'Charlotte P. & Barnaby',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_review1_author', array(
		'label'   => __( 'Review 1 Author', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_review1_text', array(
		'default'           => 'My British Shorthair Barnaby immediately claimed this donut bed. He kneaded it for 20 minutes straight and hasn’t slept anywhere else since. The aesthetic looks like luxury human furniture, not cheap plastic pet shop stuff.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'kt_review1_text', array(
		'label'   => __( 'Review 1 Text', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'kt_review2_author', array(
		'default'           => 'Liam W. & Cleo',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_review2_author', array(
		'label'   => __( 'Review 2 Author', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_review2_text', array(
		'default'           => 'Usually my cat Cleo prefers the cardboard delivery box over any new bed. With Kittovia, she stepped straight onto the orthopaedic fleece and curled into a tight purring loaf within 10 minutes. Exceptional UK quality.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'kt_review2_text', array(
		'label'   => __( 'Review 2 Text', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'kt_review3_author', array(
		'default'           => 'Fiona M. & Jasper',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_review3_author', array(
		'label'   => __( 'Review 3 Author', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_review3_text', array(
		'default'           => 'Super easy to keep clean! The fleece cover unzips easily and came out of the 30°C wash looking brand new. No shrinkage, no loose threads, and dispatched in less than 24 hours to Edinburgh.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'kt_review3_text', array(
		'label'   => __( 'Review 3 Text', 'kittovia' ),
		'section' => 'kittovia_reviews_section',
		'type'    => 'textarea',
	) );

	// ==========================================
	// Section: Founder Note & Promises
	// ==========================================
	$wp_customize->add_section( 'kittovia_founder_section', array(
		'title'    => __( '7. Founder Note & Promises', 'kittovia' ),
		'panel'    => 'kittovia_theme_options',
		'priority' => 60,
	) );

	$wp_customize->add_setting( 'kt_founder_note', array(
		'default'           => 'We founded Kittovia because high-street pet shops felt boring and mass-produced. Cats have distinct quirks, royal moods, and big souls. Every item we design is tested by our own rescued cats—if they do not genuinely purr or curl up within 10 minutes, we discard the prototype.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'kt_founder_note', array(
		'label'       => __( 'Founder Note Text (Rendered in Caveat font)', 'kittovia' ),
		'section'     => 'kittovia_founder_section',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'kt_founder_name', array(
		'default'           => '[Your name], Founder of Kittovia',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_founder_name', array(
		'label'   => __( 'Founder Signature', 'kittovia' ),
		'section' => 'kittovia_founder_section',
		'type'    => 'text',
	) );

	// 3 Promises
	$wp_customize->add_setting( 'kt_promise1_title', array(
		'default'           => 'Whisker-Safe Guarantee',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_promise1_title', array(
		'label'   => __( 'Promise 1 Title', 'kittovia' ),
		'section' => 'kittovia_founder_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_promise1_desc', array(
		'default'           => 'Wide, shallow bowls and open tunnels that eliminate sensory stress for delicate whiskers.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_promise1_desc', array(
		'label'   => __( 'Promise 1 Description', 'kittovia' ),
		'section' => 'kittovia_founder_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_promise2_title', array(
		'default'           => 'Chew-Safe & Non-Toxic',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_promise2_title', array(
		'label'   => __( 'Promise 2 Title', 'kittovia' ),
		'section' => 'kittovia_founder_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_promise2_desc', array(
		'default'           => 'Zero harsh chemical glues, BPA, or lead. Only certified food-grade ceramic, natural wool, and organic catnip.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_promise2_desc', array(
		'label'   => __( 'Promise 2 Description', 'kittovia' ),
		'section' => 'kittovia_founder_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_promise3_title', array(
		'default'           => '[X]-Day Nap Trial',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_promise3_title', array(
		'label'   => __( 'Promise 3 Title', 'kittovia' ),
		'section' => 'kittovia_founder_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kt_promise3_desc', array(
		'default'           => 'If your cat decides they prefer the cardboard shipping box, simply return the product for a full refund.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kt_promise3_desc', array(
		'label'   => __( 'Promise 3 Description', 'kittovia' ),
		'section' => 'kittovia_founder_section',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'kittovia_customize_register' );

/**
 * Sanitize Checkbox
 */
function kittovia_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true == $checked ) ? true : false );
}
