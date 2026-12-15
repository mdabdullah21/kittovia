<?php
/**
 * Kittovia SVG and Template Tags Helpers
 *
 * @package Kittovia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return inline SVG code for icons
 */
function kittovia_get_svg( $icon, $args = array() ) {
	$class = isset( $args['class'] ) ? ' class="' . esc_attr( $args['class'] ) . '"' : '';
	$aria_hidden = ! empty( $args['aria_hidden'] ) ? ' aria-hidden="true"' : ' aria-hidden="true" focusable="false"';
	$width = isset( $args['width'] ) ? ' width="' . esc_attr( $args['width'] ) . '"' : '';
	$height = isset( $args['height'] ) ? ' height="' . esc_attr( $args['height'] ) . '"' : '';

	switch ( $icon ) {
		case 'cat-ears':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 40"' . $class . $aria_hidden . $width . $height . ' fill="currentColor"><path d="M12 38 C16 22, 22 4, 30 2 C36 10, 40 24, 42 38 Z"/><path d="M58 38 C60 24, 64 10, 70 2 C78 4, 84 22, 88 38 Z"/></svg>';

		case 'cat-ears-banner':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 60" preserveAspectRatio="none"' . $class . $aria_hidden . ' fill="currentColor"><path d="M0,60 L70,60 C80,30 95,5 110,0 C125,12 135,40 145,60 L175,60 C185,40 195,12 210,0 C225,5 240,30 250,60 L320,60 Z"/></svg>';

		case 'paw':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"' . $class . $aria_hidden . $width . $height . ' fill="currentColor"><path d="M12 10.5c-3.1 0-5.5 2.2-5.5 5 0 2.2 2 3.8 5.5 3.8s5.5-1.6 5.5-3.8c0-2.8-2.4-5-5.5-5z"/><ellipse cx="6.5" cy="9" rx="1.8" ry="2.4" transform="rotate(-20 6.5 9)"/><ellipse cx="10" cy="6.2" rx="1.8" ry="2.6" transform="rotate(-7 10 6.2)"/><ellipse cx="14" cy="6.2" rx="1.8" ry="2.6" transform="rotate(7 14 6.2)"/><ellipse cx="17.5" cy="9" rx="1.8" ry="2.4" transform="rotate(20 17.5 9)"/></svg>';

		case 'handdrawn-underline':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 22" fill="none" preserveAspectRatio="none"' . $class . $aria_hidden . '><path d="M4 14C35 5 75 4 156 12" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 18C48 9 98 8 148 16" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/></svg>';

		case 'bag':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>';

		case 'search':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';

		case 'star':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"' . $class . $aria_hidden . $width . $height . '><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';

		case 'star-empty':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"' . $class . $aria_hidden . $width . $height . '><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';

		case 'plus':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>';

		case 'minus':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><line x1="5" y1="12" x2="19" y2="12"/></svg>';

		case 'arrow-right':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';

		case 'close':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';

		case 'check':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><polyline points="20 6 9 17 4 12"/></svg>';

		case 'chevron-down':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"' . $class . $aria_hidden . $width . $height . '><path d="m6 9 6 6 6-6"/></svg>';

		case 'tape':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 32" fill="none"' . $class . $aria_hidden . '><path d="M0 6 L4 0 L8 6 L12 1 L16 5 L116 3 L120 8 L116 14 L120 20 L116 26 L120 32 L4 30 L0 25 L4 19 L0 13 Z" fill="rgba(255, 235, 179, 0.75)" stroke="rgba(217, 190, 120, 0.5)" stroke-width="1.2"/></svg>';
	}
	return '';
}

/**
 * Echo SVG
 */
function kittovia_svg( $icon, $args = array() ) {
	echo kittovia_get_svg( $icon, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Render Star Rating HTML
 */
function kittovia_render_stars( $rating = 5, $count = null ) {
	$rating = floatval( $rating );
	$full = floor( $rating );
	$empty = 5 - ceil( $rating );

	$output = '<div class="kt-star-rating" aria-label="' . sprintf( esc_attr__( 'Rated %s out of 5 stars', 'kittovia' ), $rating ) . '">';
	$output .= '<span class="kt-stars" aria-hidden="true">';
	for ( $i = 0; $i < $full; $i++ ) {
		$output .= kittovia_get_svg( 'star', array( 'class' => 'kt-star-filled' ) );
	}
	for ( $i = 0; $i < $empty; $i++ ) {
		$output .= kittovia_get_svg( 'star-empty', array( 'class' => 'kt-star-unfilled' ) );
	}
	$output .= '</span>';
	if ( $count !== null ) {
		$output .= '<span class="kt-rating-count">(' . intval( $count ) . ')</span>';
	}
	$output .= '</div>';

	return $output;
}
