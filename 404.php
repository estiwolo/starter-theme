<?php
/**
 * 404 error template
 */

//* Remove default loop
remove_action( 'genesis_loop', 'genesis_do_loop' );

add_action( 'genesis_loop', 'hct_genesis_404' );
function hct_genesis_404() {

		echo  '<article class="entry"><div class="post hentry">';

		echo '<div class="wp-block-group not-found-content">';

		printf( '<h1 class="entry-title">%s</h1>', esc_html__( 'That page isn\'t here.', 'genesis' ) );

		printf(
			'<p>%s <a href="%s">%s</a></p>',
			esc_html__( 'Try checking the menu above, or', 'hct-theme' ),
			esc_url( home_url( '/contact/' ) ),
			esc_html__( 'contact us.', 'hct-theme' )
		);
		
		echo '</div>';
		echo '</div></article>';

}

genesis();
