<?php
/**
 * Template for product-category-* pages: shows WooCommerce products for the matching category.
 */

get_header();

$slug       = get_post_field( 'post_name', get_the_ID() );
$cat_slug   = preg_replace( '/^product-category-/', '', $slug );
$term       = get_term_by( 'slug', $cat_slug, 'product_cat' );
$term_name  = $term && ! is_wp_error( $term ) ? $term->name : get_the_title();
?>
<main id="main">
	<section class="page-header">
		<div class="container">
			<h1><?php echo esc_html( $term_name ); ?></h1>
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
		<div class="main-content product-category-page">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			if ( $term && ! is_wp_error( $term ) ) {
				echo do_shortcode( '[products category="' . esc_attr( $cat_slug ) . '" limit="999" columns="4" paginate="true"]' );
			} else {
				?>
				<p><?php esc_html_e( 'No matching product category found.', 'mbfs-zip' ); ?></p>
				<?php
			}
			?>
		</div>
	</div>
</main>
<?php
get_footer();
