<?php
/*
 * Replaces regular spacer block, to include custom heights more neatly.
 * HTML taken from spacer block.
 * Hopefully one day this can be removed. 
 */
 
 $height = get_field( 'height' );
 $custom_style = '';
 $hideonmobile = get_field( 'hide_mobile' );
 $hideondesktop = get_field( 'hide_desktop' );
 $allowed_heights = array( 'xsmall', 'small', 'medium', 'large', 'xlarge', 'custom' );

 if ( ! in_array( $height, $allowed_heights, true ) ) {
	$height = 'large';
 }
 
 $anchor = '';
 if( !empty( $block['anchor'] ) )
	$anchor = ' id="' . esc_attr( sanitize_title( $block['anchor'] ) ) . '"';
 
 if ( $hideonmobile == true ) {
	 $hideonmobile = ' desktop';
 }
 
 if ( $hideonmobile == false ) {
	 $hideonmobile = '';
 } 
 
 if ( $hideondesktop == true ) {
	 $hideondesktop = ' mobile';
 }
 
 if ( $hideondesktop == false ) {
	 $hideondesktop = '';
 }
 
 if ( $height == 'custom') {
	$height = absint( get_field( 'custom_height' ) );
	$custom_style = $height ? ' style="height:' . esc_attr( $height ) . 'px"' : '';
 }
 
 
 
 echo '<div' . $custom_style . ' aria-hidden="true" class="wp-block-spacer spacer-' . esc_attr( $height ) . '-height ' . esc_attr( trim( $hideonmobile . $hideondesktop ) ) . '"' . $anchor . '></div>';
