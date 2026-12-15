<?php
/**
 * The template for displaying all single posts
 *
 * @package Kittovia
 */

get_header();
?>

<main id="primary" class="site-main kt-section">
	<div class="kt-container">
		<?php
		while ( have_posts() ) :
			the_post();
		?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'kt-single-article kt-card' ); ?>>
				<header class="kt-article-header">
					<span class="kt-badge kt-badge-butter"><?php echo esc_html( get_the_date() ); ?></span>
					<h1 class="kt-article-title"><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="kt-article-thumb">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="kt-article-body">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
