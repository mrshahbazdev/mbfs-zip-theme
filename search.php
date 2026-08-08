<?php
/**
 * Search results template.
 */

get_header();
?>
<main id="main">
	<section class="page-header">
		<div class="container">
			<h1><?php printf( esc_html__( 'Search results for: %s', 'mbfs-zip' ), get_search_query() ); ?></h1>
		</div>
	</section>
	<div class="container content-wrap">
		<?php if ( have_posts() ) : ?>
			<div class="cards">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'card' ); ?>>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<?php the_excerpt(); ?>
						<a class="btn btn-primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'mbfs-zip' ); ?></a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'mbfs-zip' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
