<?php
/**
 * The main template file
 *
 * @package Kittovia
 */

get_header();
?>

<main id="primary" class="site-main kt-section">
	<div class="kt-container">
		<?php if ( have_posts() ) : ?>
			<header class="kt-section-header">
				<span class="kt-badge kt-badge-butter"><?php esc_html_e( '✦ JOURNAL', 'kittovia' ); ?></span>
				<h1 class="page-title"><?php esc_html_e( 'Latest Stories & Guides', 'kittovia' ); ?></h1>
			</header>

			<div class="kt-posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
				?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'kt-card kt-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="kt-post-thumb">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'medium_large' ); ?>
								</a>
							</div>
						<?php endif; ?>
						<div class="kt-post-content">
							<span class="kt-post-date"><?php echo esc_html( get_the_date() ); ?></span>
							<h3 class="kt-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
							<a href="<?php the_permalink(); ?>" class="kt-btn kt-btn-outline kt-btn-sm">
								<?php esc_html_e( 'Read Note', 'kittovia' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php the_posts_navigation(); ?>

		<?php else : ?>
			<div class="kt-card kt-empty-notice">
				<h2><?php esc_html_e( 'Nothing Found', 'kittovia' ); ?></h2>
				<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for.', 'kittovia' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
