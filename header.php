<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'mbfs-zip' ); ?></a>
<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<img class="brand-logo" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/2015/04/56576515ea5cb144226791.gif' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="40" height="40" />
			<span class="brand-text"><?php bloginfo( 'name' ); ?><?php if ( get_bloginfo( 'description' ) ) : ?><small><?php bloginfo( 'description' ); ?></small><?php endif; ?></span>
		</a>
		<button class="nav-toggle" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'mbfs-zip' ); ?>">☰</button>
		<nav aria-label="<?php esc_attr_e( 'Main', 'mbfs-zip' ); ?>" class="main-nav">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'primary-menu',
					'fallback_cb'    => 'mbfs_zip_fallback_menu',
				)
			);
			?>
		</nav>
		<?php if ( function_exists( 'WC' ) && WC()->cart ) : ?>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="cart-link" aria-label="<?php esc_attr_e( 'Cart', 'mbfs-zip' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
			<?php $count = WC()->cart->get_cart_contents_count(); ?>
			<?php if ( $count > 0 ) : ?>
			<span class="cart-count"><?php echo esc_html( $count ); ?></span>
			<?php endif; ?>
		</a>
		<?php endif; ?>
	</div>
</header>
