<?php
/**
 * The template for the front page.
 */

get_header();

$contact_page  = get_page_by_path( 'contact-us' );
$contact_link  = $contact_page ? get_permalink( $contact_page ) : home_url( '/contact-us/' );
$shop_page     = get_page_by_path( 'shop' );
$shop_link     = $shop_page ? get_permalink( $shop_page ) : home_url( '/shop/' );
$services_link = '#services';

$hero_bg       = get_template_directory_uri() . '/assets/images/hero-bg.jpg';
$services_bg   = get_template_directory_uri() . '/assets/images/services-bg.jpg';
$about_image   = get_template_directory_uri() . '/assets/images/master-pat-chee-new.jpg';
$store_image   = get_template_directory_uri() . '/assets/images/good-fortune-gifts.jpg';
$testimonial_bg = get_template_directory_uri() . '/assets/images/testimonial-bg.jpg';

$news_slugs = array( 'what-is-fengshui', 'record-of-karma-retribution-1', 'what-is-bazi' );
$news_items = array();
foreach ( $news_slugs as $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$news_items[] = $page;
	}
}
if ( ! $news_items ) {
	$news_items = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
}

$testimonials = array();
$testimonial_post = get_posts( array( 'category_name' => 'testimonial', 'posts_per_page' => 1, 'post_status' => 'publish' ) );
if ( $testimonial_post ) {
	if ( preg_match_all( '/<p[^>]*>(.*?)<strong>(.*?)<\/strong>\s*<\/p>/is', $testimonial_post[0]->post_content, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $m ) {
			$quote  = trim( preg_replace( '/\s*&nbsp;\s*$/', '', wp_strip_all_tags( $m[1] ) ) );
			$author = trim( wp_strip_all_tags( $m[2] ) );
			if ( $quote && $author ) {
				$testimonials[] = array( 'quote' => $quote, 'author' => $author );
			}
		}
	}
}
if ( ! $testimonials ) {
	$testimonials = array(
		array( 'quote' => 'I met Patricia back in 2012 and since we had our first reading with her, we’ve been consulting her for our annual reading before the Chinese New Year. We value her advice as those became our guidance...', 'author' => 'K. Munar' ),
		array( 'quote' => 'I want to take this opportunity to thank you for your invaluable guidance and advice. You have become an important part of our lives...', 'author' => 'E. Fernando' ),
		array( 'quote' => 'I met Patricia over a casual encounter a long time ago. Over the years, she became a great friend and adviser...', 'author' => 'Gigi C' ),
		array( 'quote' => 'I met Master Pat Chee in 2009. At that time, I was having a marital and financial problem...', 'author' => 'Beth Manalo' ),
		array( 'quote' => 'Dear Patricia I couldn’t have gotten this far without you and your guidance and prayers...', 'author' => 'Cindy Dario' ),
	);
}

<?php
$front_page_id     = get_the_ID();
$elementor_built   = ! empty( get_post_meta( $front_page_id, '_elementor_data', true ) );
$elementor_preview = isset( $_GET['elementor-preview'] );

if ( $elementor_preview || $elementor_built ) {
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
} else {
?>

<main id="main" class="site-main">

	<!-- Hero -->
	<section class="home-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');">
		<div class="home-hero-overlay"></div>
		<div class="container home-hero-content animate fade-up is-visible">
			<div class="home-hero-text">
				<h1>Good Fortune Feng Shui &amp; Gifts</h1>
				<p>Discover Destiny Readings, Feng Shui Consultations &amp; Auspicious Products for a Balanced, Prosperous Life.</p>
			</div>
			<div class="home-hero-cta">
				<a href="<?php echo esc_url( $services_link ); ?>" class="btn btn-orange animate zoom-in delay-2 is-visible">Explore Services</a>
			</div>
		</div>
	</section>

	<!-- About -->
	<section class="home-section about-section">
		<div class="container">
			<div class="about-grid">
				<div class="about-text animate fade-left">
					<h2 class="section-title">Feng Shui Master Chee</h2>
					<p>Feng Shui Master Pat Chee has been in Feng shui business for over 20 years. Earlier Master Pat Chee studied under Grand Master Lillian Too (Malaysia) and graduated with a Master Practitioner of Feng Shui (MPC). She further her study, trained under Master Raymond-LO (Hong Kong-China) and graduated with a Master of Feng Shui - Consultant in School of Destiny. She also learned Face Reading and Four Pillars of Destiny with Mastery Academy of Chinese Metaphysics in Malaysia with the well known Master Joey Yap (Malaysia).</p>
					<p>She currently owns feng shui stores in New York and New Jersey offering all kinds of Feng Shui products. Master Pat Chee offer professional Personal Destiny Reading and Feng Shui Consultation for business and residence. Her insight on traditional Destiny Reading and Feng Shui Consultation has helped many people to their life problems in all walks of life. She had been also interviewed by local papers of the Jersey Journal, Philippine Times and Asian Journal.</p>
				</div>
				<div class="about-image animate fade-right delay-2">
					<img src="<?php echo esc_url( $about_image ); ?>" alt="Feng Shui Master Pat Chee" loading="lazy" />
				</div>
			</div>
		</div>
	</section>

	<!-- Services -->
	<section id="services" class="home-section bg-light">
		<div class="container">
			<div class="services-intro">
				<div class="animate fade-up">
					<h2 class="section-title">Consultation Offer By Master Chee</h2>
				</div>
				<p class="services-intro-text animate fade-up delay-1">Feng Shui Master Chee: Offer insights into your destiny and help improve a person’s health, wealth, career, relationship, love and life in general! Good Fortune Feng Shui store offering thousand of Feng Shui enhancers, remedies, cures and tools.</p>
			</div>

			<div class="services-grid" style="background-image: url('<?php echo esc_url( $services_bg ); ?>');">
				<div class="services-grid-overlay"></div>

				<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'destiny-reading' ) ) ?: home_url( '/destiny-reading/' ) ); ?>" class="service-card animate zoom-in delay-1">
					<span class="service-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M16.2 7.8l-2 6.6-6.6 2 2-6.6 6.6-2z"></path></svg>
					</span>
					<h3>Bazi Reading</h3>
					<p>If you want to gain deeper insight into your personality, potential, and future, Bazi reading can help.</p>
				</a>

				<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'feng-shui-home' ) ) ?: home_url( '/feng-shui-home/' ) ); ?>" class="service-card animate zoom-in delay-2">
					<span class="service-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
					</span>
					<h3>Feng Shui For Home And Office</h3>
					<p>When a home suffers from poor Feng Shui, occupants may experience a myriad of challenges that disrupt.</p>
				</a>

				<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'traditional-chinese-weddings' ) ) ?: home_url( '/traditional-chinese-weddings/' ) ); ?>" class="service-card animate zoom-in delay-3">
					<span class="service-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"></path></svg>
					</span>
					<h3>Wedding Date Selection</h3>
					<p>A good wedding date selection is a good remedy to minimize the in-compatibility of the couple of their BaZi.</p>
				</a>

				<a href="#" class="service-card animate zoom-in delay-4">
					<span class="service-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
					</span>
					<h3>Baby English Name</h3>
					<p>Everything that is tied to our official documentation such as our passport or national identification card.</p>
				</a>

				<a href="#" class="service-card animate zoom-in delay-5">
					<span class="service-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"></circle><path d="M6 21v-4a4 4 0 0 1 8 0v4"></path><path d="M9 12h6"></path></svg>
					</span>
					<h3>Caesaran Baby Date Selection</h3>
					<p>When it comes to childbirth, parents want the best for their child. They go through great lengths to ensure their child is born.</p>
				</a>

				<a href="#" class="service-card animate zoom-in delay-6">
					<span class="service-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2 4 4 1-3 3 1 4-4-2-4 2 1-4-3-3 4-1z"></path></svg>
					</span>
					<h3>Space Cleansing And Clearance</h3>
					<p>Space cleansing and clearance in Feng Shui refer to the practice of clearing and purifying the energy in a space.</p>
				</a>
			</div>
		</div>
	</section>

	<!-- Store / Video -->
	<section class="home-section">
		<div class="container">
			<div class="store-grid">
				<div class="store-media animate fade-left">
					<img src="<?php echo esc_url( $store_image ); ?>" alt="Good Fortune Feng Shui and Gifts" loading="lazy" />
				</div>
				<div class="store-text animate fade-right">
					<h2 class="section-title">Good Fortune Feng Shui &amp; Gifts</h2>
					<p>She currently owns feng shui stores in New York and New Jersey offering all kinds of Feng Shui products. Master Pat Chee offer professional Personal Destiny Reading and Feng Shui Consultation for business and residence.</p>
					<p>Her insight on traditional Destiny Reading and Feng Shui Consultation has helped many people to their life problems in all walks of life.</p>
					<p>She had been also interviewed by local papers of the Jersey Journal, Philippine Times and Asian Journal.</p>
					<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'shop' ) ) ?: home_url( '/shop/' ) ); ?>" class="btn btn-orange animate zoom-in delay-2">Visit Shop</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Testimonial Slider -->
	<section class="home-section testimonial-section" style="background-image: url('<?php echo esc_url( $testimonial_bg ); ?>');">
		<div class="testimonial-overlay"></div>
		<div class="container testimonial-content animate fade-up">
			<h2 class="section-title light">Testimonial</h2>
			<?php if ( $testimonials ) : ?>
			<div class="testimonial-slider" data-autoplay="5000">
				<div class="testimonial-track">
					<?php foreach ( $testimonials as $t ) : ?>
					<div class="testimonial-slide">
						<div class="stars" aria-label="5 stars">
							<?php for ( $i = 0; $i < 5; $i++ ) : ?>
							<svg viewBox="0 0 24 24" fill="currentColor" stroke="none" class="star"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
							<?php endfor; ?>
						</div>
						<blockquote><p><?php echo esc_html( $t['quote'] ); ?></p></blockquote>
						<cite><?php echo esc_html( $t['author'] ); ?></cite>
					</div>
					<?php endforeach; ?>
				</div>
				<button class="testimonial-prev" aria-label="Previous testimonial">❮</button>
				<button class="testimonial-next" aria-label="Next testimonial">❯</button>
				<div class="testimonial-dots">
					<?php for ( $i = 0; $i < count( $testimonials ); $i++ ) : ?>
					<button data-slide="<?php echo esc_attr( $i ); ?>" aria-label="Go to testimonial <?php echo esc_attr( $i + 1 ); ?>"<?php echo 0 === $i ? ' class="active"' : ''; ?>></button>
					<?php endfor; ?>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- News -->
	<section class="home-section bg-light">
		<div class="container">
			<h2 class="section-title centered animate fade-up">news &amp; Article</h2>
			<?php if ( $news_items ) : ?>
			<div class="news-grid">
				<?php $ni = 0; foreach ( $news_items as $item ) : $ni++; ?>
				<article class="news-card animate fade-up delay-<?php echo esc_attr( $ni ); ?>">
					<h3><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
					<p><?php echo esc_html( get_the_excerpt( $item ) ); ?></p>
					<a href="<?php echo esc_url( get_permalink( $item ) ); ?>" class="read-more">Read More »</a>
				</article>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php
}
get_footer();
