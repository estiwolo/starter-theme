<?php 

/**
 * Footer
 *
 * @package      HCStarter

**/

// Remove Genesis footer
remove_action('genesis_footer', 'genesis_do_footer');
remove_action('genesis_footer', 'genesis_footer_markup_open', 5);
remove_action('genesis_footer', 'genesis_footer_markup_close', 15);

// Removes footer entry meta
remove_action( 'genesis_entry_footer', 'genesis_post_meta' );

define( 'HCT_FOOTER_PATTERN_SLUG', 'site-footer' );

// Shortcode: current year
add_shortcode( 'current_year', 'hct_current_year' );
function hct_current_year() {
	return esc_html( wp_date( 'Y' ) );
}

add_action( 'genesis_footer', 'hct_block_footer' );
function hct_block_footer() {
	$footer_pattern = hct_get_footer_pattern();

	if ( $footer_pattern ) {
		echo '<div class="site-footer__blocks">';
		echo do_shortcode( do_blocks( $footer_pattern->post_content ) );
		echo '</div>';
		return;
	}

	printf(
		'<p class="site-footer__copyright">&copy; %s %s</p>',
		esc_html( wp_date( 'Y' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);

}

function hct_get_footer_pattern() {
	$footer_pattern = get_page_by_path( HCT_FOOTER_PATTERN_SLUG, OBJECT, 'wp_block' );

	if ( $footer_pattern instanceof WP_Post && 'publish' === $footer_pattern->post_status ) {
		return $footer_pattern;
	}

	return false;
}

add_action( 'after_switch_theme', 'hct_create_default_footer_pattern' );
function hct_create_default_footer_pattern() {
	if ( hct_get_footer_pattern() || ! post_type_exists( 'wp_block' ) ) {
		return;
	}

	wp_insert_post(
		array(
			'post_title'   => __( 'Site Footer', 'hct-theme' ),
			'post_name'    => HCT_FOOTER_PATTERN_SLUG,
			'post_type'    => 'wp_block',
			'post_status'  => 'publish',
			'post_content' => '<!-- wp:group {"className":"footer-pattern"} --><div class="wp-block-group footer-pattern"><!-- wp:paragraph --><p>&copy; [current_year] ' . esc_html( get_bloginfo( 'name' ) ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
		)
	);
}

add_action( 'admin_menu', 'hct_footer_pattern_admin_menu' );
function hct_footer_pattern_admin_menu() {
	add_theme_page(
		__( 'Footer Pattern', 'hct-theme' ),
		__( 'Footer Pattern', 'hct-theme' ),
		'edit_theme_options',
		'hct-footer-pattern',
		'hct_footer_pattern_admin_page'
	);
}

function hct_footer_pattern_admin_page() {
	if ( isset( $_POST['hct_create_footer_pattern'] ) && check_admin_referer( 'hct_create_footer_pattern' ) ) {
		hct_create_default_footer_pattern();
	}

	$footer_pattern = hct_get_footer_pattern();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Footer Pattern', 'hct-theme' ); ?></h1>
		<p><?php esc_html_e( 'The site footer is rendered from a synced pattern named Site Footer with the slug site-footer.', 'hct-theme' ); ?></p>

		<?php if ( $footer_pattern ) : ?>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( get_edit_post_link( $footer_pattern->ID, '' ) ); ?>">
					<?php esc_html_e( 'Edit Footer Pattern', 'hct-theme' ); ?>
				</a>
			</p>
		<?php else : ?>
			<form method="post">
				<?php wp_nonce_field( 'hct_create_footer_pattern' ); ?>
				<button class="button button-primary" type="submit" name="hct_create_footer_pattern" value="1">
					<?php esc_html_e( 'Create Footer Pattern', 'hct-theme' ); ?>
				</button>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
