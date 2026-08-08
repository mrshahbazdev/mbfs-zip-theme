<footer class="site-footer">
	<div class="footer-top-border"></div>
	<div class="container">
		<div class="footer-grid">
			<div class="footer-col footer-brand">
				<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="footer-logo-icon">☯</span>
					<span><?php bloginfo( 'name' ); ?><?php if ( get_bloginfo( 'description' ) ) : ?><small><?php bloginfo( 'description' ); ?></small><?php endif; ?></span>
				</a>
				<p><?php esc_html_e( 'Feng Shui Master Pat Chee has been in Feng shui business for over 20 years.', 'mbfs-zip' ); ?></p>
				<p class="footer-contact"><a href="tel:718-614-7756">718-614-7756</a> · <a href="tel:201-332-3688">201-332-3688</a></p>
				<div class="social-links">
					<a href="https://www.facebook.com/goodfortunefengshui/" aria-label="<?php esc_attr_e( 'Facebook', 'mbfs-zip' ); ?>" target="_blank" rel="noopener">
						<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
					</a>
					<a href="https://www.instagram.com/masterchee88/" aria-label="<?php esc_attr_e( 'Instagram', 'mbfs-zip' ); ?>" target="_blank" rel="noopener">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
					</a>
				</div>
			</div>
			<div class="footer-col">
				<h4><?php esc_html_e( 'Categories', 'mbfs-zip' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-categories',
						'container'      => false,
						'fallback_cb'    => 'mbfs_zip_footer_categories_fallback',
						'depth'          => 1,
						'items_wrap'     => '<ul>%3$s</ul>',
					)
				);
				?>
			</div>
			<div class="footer-col">
				<h4><?php esc_html_e( 'Product Categories', 'mbfs-zip' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-product-categories',
						'container'      => false,
						'fallback_cb'    => 'mbfs_zip_footer_product_categories_fallback',
						'walker'         => new MBFS_ZIP_Product_Cat_Count_Walker(),
						'depth'          => 1,
						'items_wrap'     => '<ul>%3$s</ul>',
					)
				);
				?>
			</div>
			<div class="footer-col">
				<h4><?php esc_html_e( 'Information', 'mbfs-zip' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-information',
						'container'      => false,
						'fallback_cb'    => 'mbfs_zip_footer_information_fallback',
						'depth'          => 1,
						'items_wrap'     => '<ul>%3$s</ul>',
					)
				);
				?>
			</div>
		</div>
		<div class="footer-bottom">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'mbfs-zip' ); ?></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
