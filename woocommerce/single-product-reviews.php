<?php
/**
 * Display single product reviews (comments)
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product-reviews.php.
 *
 * @package Kittovia
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! comments_open() ) {
	return;
}
?>
<div id="reviews" class="woocommerce-Reviews kt-product-reviews-section">
	<div id="comments">
		<div class="kt-section-header">
			<span class="kt-badge kt-badge-butter kt-tilt-left"><?php esc_html_e( '✦ REAL GUARDIAN REVIEWS', 'kittovia' ); ?></span>
			<h2><?php esc_html_e( 'Customer Reviews', 'kittovia' ); ?></h2>
		</div>

		<?php if ( have_comments() ) : ?>
			<div class="kt-reviews-summary-card">
				<div class="kt-score-col">
					<div class="kt-score-big"><?php echo esc_html( number_format( (float) $product->get_average_rating(), 1 ) ); ?></div>
					<?php echo kittovia_render_stars( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="kt-score-sub"><?php echo sprintf( esc_html__( 'Based on %d reviews', 'kittovia' ), $product->get_review_count() ); ?></div>
				</div>

				<div class="kt-score-bars">
					<div class="kt-bar-row">
						<span>5★</span>
						<div class="kt-bar-track"><div class="kt-bar-fill" style="width: 85%;"></div></div>
						<span>85%</span>
					</div>
					<div class="kt-bar-row">
						<span>4★</span>
						<div class="kt-bar-track"><div class="kt-bar-fill" style="width: 12%;"></div></div>
						<span>12%</span>
					</div>
					<div class="kt-bar-row">
						<span>3★</span>
						<div class="kt-bar-track"><div class="kt-bar-fill" style="width: 3%;"></div></div>
						<span>3%</span>
					</div>
				</div>

				<div class="kt-score-action">
					<a href="#review_form_wrapper" class="kt-btn kt-btn-primary" style="width: 100%;">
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

				<ol class="commentlist kt-reviews-snap-row" style="list-style: none;">
					<?php wp_list_comments( apply_filters( 'woocommerce_product_review_list_args', array( 'callback' => 'woocommerce_comments' ) ) ); ?>
				</ol>
			</div>

		<?php else : ?>
			<p class="woocommerce-noreviews kt-card" style="padding: 24px; text-align: center; margin-bottom: 32px;">
				<?php esc_html_e( 'There are no reviews yet. Be the first to review this cat-tested item!', 'kittovia' ); ?>
			</p>
		<?php endif; ?>
	</div>

	<?php if ( get_option( 'woocommerce_review_rating_verification_required' ) === 'no' || wc_customer_bought_product( '', get_current_user_id(), $product->get_id() ) ) : ?>
		<div id="review_form_wrapper" class="kt-add-review-card">
			<div id="review_form">
				<?php
				$commenter    = wp_get_current_commenter();
				$comment_form = array(
					'title_reply'         => have_comments() ? esc_html__( 'Add a Review', 'kittovia' ) : sprintf( esc_html__( 'Be the first to review &ldquo;%s&rdquo;', 'kittovia' ), get_the_title() ),
					'title_reply_to'      => esc_html__( 'Leave a Reply to %s', 'kittovia' ),
					'title_reply_before'  => '<h3 id="reply-title" class="comment-reply-title" style="margin-bottom: 10px;">',
					'title_reply_after'   => '</h3>',
					'comment_notes_after' => '',
					'label_submit'        => esc_html__( 'Submit Review', 'kittovia' ),
					'logged_in_as'        => '',
					'comment_field'       => '',
				);

				$account_page_url = wc_get_page_permalink( 'myaccount' );
				if ( $account_page_url ) {
					/* translators: %s opening and closing link tags respectively */
					$comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf( esc_html__( 'You must be %1$slogged in%2$s to post a review.', 'kittovia' ), '<a href="' . esc_url( $account_page_url ) . '">', '</a>' ) . '</p>';
				}

				if ( wc_review_ratings_enabled() ) {
					$comment_form['comment_field'] = '<div class="comment-form-rating"><label for="rating">' . esc_html__( 'Your rating', 'kittovia' ) . ( wc_review_ratings_required() ? '&nbsp;<span class="required">*</span>' : '' ) . '</label><select name="rating" id="rating" required>
						<option value="">' . esc_html__( 'Rate&hellip;', 'kittovia' ) . '</option>
						<option value="5">' . esc_html__( 'Perfect', 'kittovia' ) . '</option>
						<option value="4">' . esc_html__( 'Good', 'kittovia' ) . '</option>
						<option value="3">' . esc_html__( 'Average', 'kittovia' ) . '</option>
						<option value="2">' . esc_html__( 'Not that bad', 'kittovia' ) . '</option>
						<option value="1">' . esc_html__( 'Very poor', 'kittovia' ) . '</option>
					</select></div>';
				}

				$comment_form['comment_field'] .= '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Your review', 'kittovia' ) . '&nbsp;<span class="required">*</span></label><textarea id="comment" class="kt-review-textarea" name="comment" cols="45" rows="5" required></textarea></p>';

				comment_form( apply_filters( 'woocommerce_product_review_comment_form_args', $comment_form ) );
				?>
			</div>
		</div>
	<?php endif; ?>
</div>
