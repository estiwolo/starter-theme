<?php
/**
 * Blocks
 *
 * @package      HCStarter

**/

add_filter( 'block_categories_all', 'hct_custom_block_category', 10, 2);
function hct_custom_block_category( $categories, $post ) {
	return array_merge(
		$categories,
		array(
			array(
				'slug'  => 'hct-theme',
				'title' => __( 'Theme Blocks', 'hct-theme' ),
			),
		)
	);
}
