<?php 

/**
 * Header 
 *
 * @package      HCStarter

**/

add_theme_support( 'genesis-menus', array( 'primary' => __( 'Desktop Menu', 'genesis' ) ) );
remove_action( 'genesis_after_header', 'genesis_do_nav' );
remove_action( 'genesis_site_title', 'genesis_seo_site_title' );


// Adding custom menus
add_action( 'after_setup_theme', 'hct_register_nav_menu', 0 );
function hct_register_nav_menu(){
	register_nav_menus( array(
		'mobile_menu'  => __( 'Responsive', 'text_domain' ),
	) );
}

// Setup header
add_action( 'genesis_header', 'hct_header' );
function hct_header() {
	$site_name      = get_bloginfo( 'name' );
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	$logo_path      = '/images/logo.svg';
	$logo_url       = file_exists( get_stylesheet_directory() . $logo_path ) ? get_stylesheet_directory_uri() . $logo_path : '';
	?>
	<h1 itemprop="headline" class="site-title">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="site-name"><?php echo esc_html( $site_name ); ?></span>
			<?php if ( $custom_logo_id ) : ?>
				<?php
				echo wp_get_attachment_image(
					$custom_logo_id,
					'full',
					false,
					array(
						'class' => 'site-title__logo',
						'alt'   => esc_attr( $site_name ),
					)
				);
				?>
			<?php elseif ( $logo_url ) : ?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?> logo" />
			<?php endif; ?>
		</a>
	</h1>

	<?php 
	
	genesis_do_nav();

//  Use if want to include a block in the header	
//	$block_content = '<!-- wp:block {"ref": 1} /-->';    
//   echo '<div class="desktop">' . do_blocks($block_content) . '</div>';
	?>

	<button type="button" class="menu-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'hct-theme' ); ?>">
		<span></span> <span></span> <span></span> <span></span>
	</button>
	
	<nav class="mobile-menu-wrap" id="mobile-menu" aria-label="<?php esc_attr_e( 'Mobile menu', 'hct-theme' ); ?>">
		<?php 
			 wp_nav_menu(
				array(
					'theme_location' => 'mobile_menu',
					'menu_class'     => 'genesis-nav-menu mobile-menu',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
		//	 echo do_blocks($block_content);
		?>
	</nav>
	
	<?php 
}
