<?php
/**
 * The template for displaying all single posts.
 */

get_header();
?>
<main id="main" class="service-page">
	<section class="page-header">
		<div class="container">
			<h1><?php single_post_title(); ?></h1>
			<div class="post-meta">
				<?php
				echo '<span>' . esc_html( get_the_date() ) . '</span>';
				if ( get_the_category_list() ) {
					echo ' <span>' . get_the_category_list( ', ' ) . '</span>';
				}
				?>
			</div>
		</div>
	</section>
	<div class="container content-wrap">
		<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'main-content' ); ?>>
			<div class="entry-content service-entry">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links">',
						'after'  => '</div>',
					)
				);
				?>
			</div>
		</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
