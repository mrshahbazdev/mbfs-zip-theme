<?php
/**
 * WooCommerce wrapper template.
 */

get_header();
?>
<main id="main">
	<div class="container content-wrap">
		<article class="main-content">
			<?php woocommerce_content(); ?>
		</article>
	</div>
</main>
<?php
get_footer();
