<?php
/**
 * Blog posts listing template.
 */

get_header();
?>
<main id="main">
	<section class="page-header">
		<div class="container">
			<h1><?php echo esc_html( single_post_title( '', false ) ? single_post_title( '', false ) : __( 'Blog', 'mbfs-zip' ) ); ?></h1>
		</div>
	</section>
	<div class="container content-wrap">
		<?php if ( have_posts() ) : ?>
			<div class="cards blog-cards">
				<?php
				$delay = 1;
				while ( have_posts() ) :
					the_post();
					$delay_class = $delay > 1 ? ' delay-' . min( $delay, 3 ) : '';
					$delay++;
					?>
					<article <?php post_class( 'card animate fade-up' . $delay_class ); ?>>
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
