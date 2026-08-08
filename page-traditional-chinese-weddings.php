<?php
/**
 * Template for the Traditional Chinese Weddings page.
 */

get_header();
?>
<main id="main">
	<section class="page-header">
		<div class="container">
			<h1><?php single_post_title(); ?></h1>
			<?php
			if ( function_exists( 'woocommerce_breadcrumb' ) ) {
				woocommerce_breadcrumb(
					array(
						'delimiter'   => '<span> / </span>',
						'wrap_before' => '<ol class="breadcrumb" itemprop="breadcrumb">',
						'wrap_after'  => '</ol>',
					)
				);
			}
			?>
		</div>
	</section>
	<div class="container content-wrap">
		<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'main-content wedding-page' ); ?>>
			<div class="entry-content">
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
