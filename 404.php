<?php
/**
 * 404 template.
 */

get_header();
?>
<main id="main">
	<section class="page-header">
		<div class="container">
			<h1><?php esc_html_e( 'Page not found', 'mbfs-zip' ); ?></h1>
		</div>
	</section>
	<div class="container content-wrap">
		<article class="main-content text-center">
			<p><?php esc_html_e( 'The page you are looking for does not exist.', 'mbfs-zip' ); ?></p>
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'mbfs-zip' ); ?></a>
		</article>
	</div>
</main>
<?php
get_footer();
