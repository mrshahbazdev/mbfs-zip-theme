<?php
/**
 * MBFS Zip Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'MBFS_ZIP_VERSION' ) ) {
	define( 'MBFS_ZIP_VERSION', '1.4.6' );
}

add_action( 'after_setup_theme', 'mbfs_zip_setup' );
function mbfs_zip_setup() {
	load_theme_textdomain( 'mbfs-zip', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 400,
		'single_image_width'    => 600,
		'product_grid'          => array(
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 6,
		),
	) );

	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'                   => __( 'Primary Menu', 'mbfs-zip' ),
			'footer-categories'         => __( 'Footer - Categories', 'mbfs-zip' ),
			'footer-product-categories' => __( 'Footer - Product Categories', 'mbfs-zip' ),
			'footer-information'        => __( 'Footer - Information', 'mbfs-zip' ),
		)
	);
}

add_action( 'wp_enqueue_scripts', 'mbfs_zip_scripts' );
function mbfs_zip_scripts() {
	wp_enqueue_style( 'mbfs-zip-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Serif+SC:wght@400;700&display=swap', array(), null );
	wp_enqueue_style( 'mbfs-zip-theme', get_template_directory_uri() . '/assets/theme.css', array(), MBFS_ZIP_VERSION );
	wp_enqueue_style( 'mbfs-zip-style', get_stylesheet_uri(), array( 'mbfs-zip-theme' ), MBFS_ZIP_VERSION );
	wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true );
	wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array( 'gsap' ), '3.12.2', true );
	wp_enqueue_script( 'mbfs-zip-theme', get_template_directory_uri() . '/assets/theme.js', array( 'gsap', 'gsap-scrolltrigger' ), MBFS_ZIP_VERSION, true );

	// Force About Us hero card/button styles even when combined CSS is cached.
	wp_add_inline_style(
		'mbfs-zip-theme',
		'.about-hero-card{text-align:center;padding:1.5rem;background:#fffdf5;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.08);max-width:600px;margin:0 auto}' .
		'.about-hero-card>a:first-child{display:block}' .
		'.about-hero-img{max-width:100%;height:auto;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.1);transition:transform .3s}' .
		'.about-hero-card>a:first-child:hover .about-hero-img{transform:scale(1.03)}' .
		'.about-hero-btn{display:inline-block;margin-top:1rem;padding:.75rem 1.75rem;background:#f26522;color:#fff!important;text-decoration:none!important;border-radius:9999px;font-weight:700;text-transform:uppercase;transition:background .3s,transform .3s}' .
		'.about-hero-btn:hover{background:#c41e3a;transform:translateY(-2px)}'
	);
}

add_action( 'after_setup_theme', 'mbfs_zip_wc_tweaks', 20 );
function mbfs_zip_wc_tweaks() {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}

// WooCommerce default styles are kept to maintain product grid layout.

/**
 * Use a shared template for Chinese Zodiac animal pages.
 */
add_filter( 'page_template', 'mbfs_zip_zodiac_page_template' );
function mbfs_zip_zodiac_page_template( $template ) {
	if ( ! is_page() ) {
		return $template;
	}

	$zodiac_slugs = array(
		'rat-2', 'ox', 'tiger', 'rabbit', 'dragon', 'snake',
		'horse', 'sheep-2', 'monkey-2', 'rooster', 'dog-3', 'pig',
	);

	if ( is_page( $zodiac_slugs ) ) {
		$new = get_template_directory() . '/page-zodiac.php';
		if ( file_exists( $new ) ) {
			return $new;
		}
	}

	return $template;
}

add_filter( 'page_template', 'mbfs_zip_product_category_page_template' );
function mbfs_zip_product_category_page_template( $template ) {
	if ( ! is_page() ) {
		return $template;
	}

	$slug = get_post_field( 'post_name' );
	if ( strpos( $slug, 'product-category-' ) === 0 ) {
		$new = get_template_directory() . '/page-product-category.php';
		if ( file_exists( $new ) ) {
			return $new;
		}
	}

	return $template;
}

/**
 * Remove responsive srcset/sizes from images that use bundled theme assets.
 * Those assets only include a few resized copies, so srcset can 404.
 */
add_filter( 'the_content', 'mbfs_zip_fix_theme_asset_images', 15 );
function mbfs_zip_fix_theme_asset_images( $content ) {
	if ( ! preg_match( '/assets\/images/i', $content ) ) {
		return $content;
	}

	return preg_replace_callback(
		'/<img([^>]+)>/i',
		function ( $matches ) {
			$tag = $matches[1];
			if ( preg_match( '/src=["\'][^"\']*assets\/images[^"\']*["\']/i', $tag ) ) {
				$tag = preg_replace( '/\s+(srcset|sizes)=["\'][^"\']*["\']/i', '', $tag );
			}
			return '<img' . $tag . '>';
		},
		$content
	);
}

/**
 * Convert absolute internal image/post URLs to relative paths so content
 * keeps working when the site is moved to another domain (e.g. live update).
 */
add_filter( 'the_content', 'mbfs_zip_relative_content_urls', 20 );

/**
 * Reformat the Contact us page content into a card layout with click-to-call phone links.
 */
add_filter( 'the_content', 'mbfs_zip_contact_card_layout', 25 );
function mbfs_zip_contact_card_layout( $content ) {
	if ( ! is_page( 'contact-us' ) || empty( $content ) ) {
		return $content;
	}

	if ( false === stripos( $content, '<h4' ) ) {
		return $content;
	}

	$doc = new DOMDocument( '1.0', 'UTF-8' );
	libxml_use_internal_errors( true );
	$doc->loadHTML( mb_convert_encoding( $content, 'HTML-ENTITIES', 'UTF-8' ), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();

	$xpath = new DOMXPath( $doc );
	$h4s   = $xpath->query( '//h4' );
	if ( ! $h4s->length ) {
		return $content;
	}

	$info = $doc->createElement( 'div' );
	$info->setAttribute( 'class', 'contact-info-cards' );

	foreach ( $h4s as $h4 ) {
		$card = $doc->createElement( 'div' );
		$card->setAttribute( 'class', 'contact-card' );

		$inner = '';
		foreach ( $h4->childNodes as $child ) {
			$inner .= $doc->saveHTML( $child );
		}

		$inner = preg_replace_callback(
			'/\b(\d{3}-\d{3}-\d{4})\b/',
			function ( $m ) {
				return '<a href="tel:' . esc_attr( $m[1] ) . '">' . esc_html( $m[1] ) . '</a>';
			},
			$inner
		);

		$frag = $doc->createDocumentFragment();
		$frag->appendXML( $inner );
		$card->appendChild( $frag );

		$info->appendChild( $card );
	}

	$first_h4 = $h4s->item( 0 );
	$first_h4->parentNode->insertBefore( $info, $first_h4 );

	foreach ( $h4s as $h4 ) {
		$h4->parentNode->removeChild( $h4 );
	}

	$figures = $xpath->query( '//figure' );
	if ( $figures->length ) {
		$figures->item( 0 )->setAttribute( 'class', 'contact-image' );
	}

	return $doc->saveHTML();
}
function mbfs_zip_relative_content_urls( $content ) {
	if ( empty( $content ) ) {
		return $content;
	}

	$home       = home_url( '/' );
	$patterns   = array(
		$home,
		'https://mybestfengshui.com/',
		'http://mybestfengshui.com/',
	);

	foreach ( $patterns as $pattern ) {
		if ( strpos( $content, $pattern ) !== false ) {
			$content = str_replace( $pattern, '/', $content );
		}
	}

	return $content;
}

/**
 * Clean menu items: remove empty/unset/Shop links and normalize About/Contact labels.
 */
add_filter( 'wp_nav_menu_objects', 'mbfs_zip_clean_menu_items' );
function mbfs_zip_clean_menu_items( $items ) {
	$home = trailingslashit( home_url( '/' ) );
	foreach ( $items as $key => $item ) {
		$url = isset( $item->url ) ? $item->url : '';
		if ( empty( $url ) || '#' === $url || false !== strpos( $url, '/shop/' ) ) {
			unset( $items[ $key ] );
			continue;
		}
		if ( false !== strpos( $url, '/about-us/' ) ) {
			$item->title = esc_html__( 'About Us', 'mbfs-zip' );
		}
		if ( false !== strpos( $url, '/contact-us/' ) ) {
			$item->title = esc_html__( 'Contact us', 'mbfs-zip' );
		}
	}
	return array_values( $items );
}

function mbfs_zip_fallback_menu() {
	$menu = wp_get_nav_menu_object( 'Primary Menu' );
	if ( ! $menu || is_wp_error( $menu ) ) {
		$menu = wp_get_nav_menu_object( 'primary' );
	}
	if ( $menu && ! is_wp_error( $menu ) ) {
		wp_nav_menu(
			array(
				'menu'       => $menu->term_id,
				'container'  => false,
				'menu_id'    => 'primary-menu',
				'fallback_cb' => false,
			)
		);
		return;
	}

	$links = array(
		home_url( '/' )              => __( 'Home', 'mbfs-zip' ),
		home_url( '/about-us/' )     => __( 'About Us', 'mbfs-zip' ),
		home_url( '/chinese-zodiac/' ) => __( 'Zodiac', 'mbfs-zip' ),
		home_url( '/bagua-map/' )    => __( 'Bagua', 'mbfs-zip' ),
		home_url( '/blog/' )         => __( 'Blog', 'mbfs-zip' ),
		home_url( '/contact-us/' )   => __( 'Contact us', 'mbfs-zip' ),
	);
	echo '<ul>';
	foreach ( $links as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Auto-create a default "Primary Menu" on theme activation so the header is editable from Appearance > Menus.
 */
add_action( 'after_switch_theme', 'mbfs_zip_create_default_primary_menu' );
add_action( 'admin_init', 'mbfs_zip_create_default_primary_menu' );
function mbfs_zip_create_default_primary_menu() {
	if ( get_option( 'mbfs_zip_default_menu_created' ) ) {
		return;
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations['primary'] ) ) {
		update_option( 'mbfs_zip_default_menu_created', 1 );
		return;
	}

	$menu = wp_get_nav_menu_object( 'Primary Menu' );
	if ( ! $menu || is_wp_error( $menu ) ) {
		$menu_id = wp_create_nav_menu( 'Primary Menu' );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
	} else {
		$menu_id = $menu->term_id;
	}

	$items = wp_get_nav_menu_items( $menu_id );
	if ( empty( $items ) ) {
		$links = array(
			home_url( '/' )              => __( 'Home', 'mbfs-zip' ),
			home_url( '/about-us/' )     => __( 'About Us', 'mbfs-zip' ),
			home_url( '/chinese-zodiac/' ) => __( 'Zodiac', 'mbfs-zip' ),
			home_url( '/bagua-map/' )    => __( 'Bagua', 'mbfs-zip' ),
			home_url( '/blog/' )         => __( 'Blog', 'mbfs-zip' ),
			home_url( '/contact-us/' )   => __( 'Contact us', 'mbfs-zip' ),
		);
		foreach ( $links as $url => $label ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-type'   => 'custom',
					'menu-item-title'  => $label,
					'menu-item-url'    => $url,
					'menu-item-status' => 'publish',
				)
			);
		}
	}

	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'mbfs_zip_default_menu_created', 1 );
}

/**
 * Footer menu fallbacks — used when a footer menu is not assigned in the dashboard.
 */
function mbfs_zip_footer_categories_fallback() {
	$categories = array(
		'category-destinyreading'                => __( '(A) Destiny Reading', 'mbfs-zip' ),
		'category-fengshuiconsultation'          => __( '(B) Feng Shui Consultation', 'mbfs-zip' ),
		'category-e-feng-shui-master-pat-chee'     => __( '(C) Feng Shui Master Pat Chee', 'mbfs-zip' ),
		'category-record-of-karma-retribution'     => __( '(D) Records of Karmic Retribution', 'mbfs-zip' ),
		'category-year-of-the-horse-2026'          => __( '(E) Year of the Horse 2026', 'mbfs-zip' ),
		'category-testimonial'                   => __( '(F) Testimonial', 'mbfs-zip' ),
	);
	echo '<ul>';
	foreach ( $categories as $slug => $label ) {
		$url = get_permalink( get_page_by_path( $slug ) ) ?: home_url( '/' . $slug . '/' );
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function mbfs_zip_footer_product_categories_fallback() {
	$cats = array(
		'product-category-1-buddhas'          => __( '(1) Buddhas', 'mbfs-zip' ),
		'product-category-2-deities-guardians' => __( '(2) Deities / Guardians', 'mbfs-zip' ),
		'product-category-3-bracelets'        => __( '(3) Bracelets', 'mbfs-zip' ),
		'product-category-4-pendant-necklace' => __( '(4) Pendant / Necklace', 'mbfs-zip' ),
		'product-category-5-charms-tassel'    => __( '(5) Charms / Tassel', 'mbfs-zip' ),
		'product-category-6-amulets'          => __( '(6) Amulets', 'mbfs-zip' ),
		'product-category-7-12-zodiac-animals' => __( '(7) 12 Zodiac Animals', 'mbfs-zip' ),
		'product-category-8-auspicious-animals' => __( '(8) Auspicious Animals', 'mbfs-zip' ),
		'product-category-charms'             => __( '(9) Auspicious Products', 'mbfs-zip' ),
	);
	echo '<ul>';
	foreach ( $cats as $slug => $label ) {
		$url     = get_permalink( get_page_by_path( $slug ) ) ?: home_url( '/' . $slug . '/' );
		$term_slug = preg_replace( '/^product-category-/', '', $slug );
		$term    = get_term_by( 'slug', $term_slug, 'product_cat' );
		$count   = $term ? absint( $term->count ) : 0;
		$count_html = $count ? ' <span class="count">(' . esc_html( $count ) . ')</span>' : '';
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . $count_html . '</a></li>';
	}
	echo '</ul>';
}

function mbfs_zip_footer_information_fallback() {
	$links = array(
		home_url( '/' )               => __( 'Home', 'mbfs-zip' ),
		home_url( '/about-us/' )      => __( 'About Us', 'mbfs-zip' ),
		home_url( '/contact-us/' )   => __( 'Contact us', 'mbfs-zip' ),
		home_url( '/privacy-notice/' ) => __( 'Privacy Notice', 'mbfs-zip' ),
		home_url( '/shipping-returns/' ) => __( 'Shipping & Returns', 'mbfs-zip' ),
		home_url( '/store-and-location/' ) => __( 'Store and Location', 'mbfs-zip' ),
		home_url( '/sitemap/' )       => __( 'Sitemap', 'mbfs-zip' ),
	);
	echo '<ul>';
	foreach ( $links as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Append product count to footer product-category menu items when they link to a WooCommerce term.
 */
class MBFS_ZIP_Product_Cat_Count_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$classes   = empty( $data_object->classes ) ? array() : (array) $data_object->classes;
		$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $data_object, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$title = apply_filters( 'the_title', $data_object->title, $data_object->ID );

		$term_slug = '';
		if ( 'product_cat' === $data_object->object && ! empty( $data_object->object_id ) ) {
			$term  = get_term( $data_object->object_id, 'product_cat' );
			$count = $term && ! is_wp_error( $term ) ? absint( $term->count ) : 0;
			if ( $count ) {
				$title .= ' <span class="count">(' . esc_html( $count ) . ')</span>';
			}
		} elseif ( ! empty( $data_object->url ) ) {
			if ( false !== strpos( $data_object->url, '/product-category/' ) ) {
				$term_slug = basename( untrailingslashit( $data_object->url ) );
			} elseif ( false !== strpos( $data_object->url, '/product-category-' ) ) {
				$slug      = basename( untrailingslashit( $data_object->url ) );
				$term_slug = preg_replace( '/^product-category-/', '', $slug );
			}

			if ( $term_slug ) {
				$term  = get_term_by( 'slug', $term_slug, 'product_cat' );
				$count = $term ? absint( $term->count ) : 0;
				if ( $count ) {
					$title .= ' <span class="count">(' . esc_html( $count ) . ')</span>';
				}
			}
		}

		$output .= '<li' . $class_names . '><a href="' . esc_url( $data_object->url ) . '">' . $title . '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}

/**
 * Replace the old 615 card image with the new Master Pat Chee photo on the
 * Feng Shui Master Pat Chee page (slug 615-2 / post ID 615).
 */
add_filter( 'the_content', function( $content ) {
	if ( ! is_singular() || get_the_ID() !== 615 ) {
		return $content;
	}
	return preg_replace(
		'/<img[^>]*?Untitled-16-Recovereda[^>]*?>/',
		'<img alt="Feng Shui Master Pat Chee" class="alignnone wp-image-11508" decoding="async" fetchpriority="high" height="524" loading="lazy" src="/wp-content/themes/mbfs-zip-theme/assets/images/master-pat-chee-615.jpg" style="max-height:280px;width:auto;height:auto;" width="400">',
		$content,
		1
	);
}, 20 );
