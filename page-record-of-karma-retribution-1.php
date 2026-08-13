<?php
/**
 * Template for page record-of-karma-retribution-1 — falls back to the post with the same slug if a page is requested.
 */

get_header();

$fallback_post = get_posts(
    array(
        'name'        => 'record-of-karma-retribution-1',
        'post_type'   => 'post',
        'numberposts' => 1,
    )
);

$elementor_built = ! empty( get_post_meta( get_the_ID(), '_elementor_data', true ) );

if ( ! $elementor_built && ! empty( $fallback_post ) ) {
    $post = $fallback_post[0];
    setup_postdata( $post );
}
?>

<main id="main" class="service-page">
	<section class="page-header">
		<div class="container">
			<h1><?php the_title(); ?></h1>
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
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'main-content' ); ?>>
			<div class="entry-content service-entry">
				<?php the_content(); ?>
			</div>
		</article>
	</div>
</main>

<?php
get_footer();
wp_reset_postdata();
