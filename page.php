<?php
/**
 * The template for displaying all pages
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
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'kt-page-card kt-card' ); ?>>
				<header class="kt-page-header">
					<h1 class="kt-page-title"><?php the_title(); ?></h1>
				</header>

				<div class="kt-page-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
