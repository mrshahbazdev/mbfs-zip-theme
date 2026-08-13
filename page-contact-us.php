<?php
/**
 * Template for the Contact us page.
 */

get_header();

$contact_gif = get_theme_file_uri( '/assets/images/2015/04/56576515ea5cb144226791.gif' );
$contact_img = get_theme_file_uri( '/assets/images/master-pat-chee-new.jpg' );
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

	<?php
	$elementor_built = ! empty( get_post_meta( get_the_ID(), '_elementor_data', true ) );
	if ( $elementor_built ) {
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
	} else {
	?>
	<section class="home-section contact-section">
		<div class="container">
			<div class="contact-hero animate fade-up">
				<img src="<?php echo esc_url( $contact_gif ); ?>" alt="Contact us" width="143" height="143" />
				<h2>Contact Master Pat Chee for Destiny Reading, Feng Shui Consultation &amp; Feng Shui Products</h2>
			</div>

			<div class="contact-grid animate fade-up delay-1">
				<div class="contact-info">
					<a href="tel:718-614-7756" class="contact-card animate zoom-in delay-1">
						<span class="contact-icon">📞</span>
						<span class="contact-label">Call Now</span>
						<strong class="contact-number">718-614-7756</strong>
					</a>
					<a href="tel:201-332-3688" class="contact-card animate zoom-in delay-2">
						<span class="contact-icon">📞</span>
						<span class="contact-label">Call Now</span>
						<strong class="contact-number">201-332-3688</strong>
					</a>
					<div class="contact-card cta animate zoom-in delay-3">
						<p>Unlock harmony, success, and well-being in your life today!</p>
					</div>
				</div>
				<div class="contact-image animate fade-right delay-2">
					<img src="<?php echo esc_url( $contact_img ); ?>" alt="Feng Shui Master Pat Chee" loading="lazy" />
				</div>
			</div>

		</div>
	</section>
	<?php } ?>
</main>
<?php
get_footer();
