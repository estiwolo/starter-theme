<?php 
/*
 * SVG image
 * Custom html blocks do the same thing, but they always show in html mode and we want to show preview mode. 
 */
 
 $svg = get_field( 'svg_code' );
 

/* Set class & alignment */
$classes = array( 'svg-img' );
if( !empty( $block['className'] ) )
    $classes = array_merge( $classes, explode( ' ', $block['className'] ) ); 

if( !empty($block['align']) ) {
    $classes[] = 'align' . $block['align'];
}


echo '<div class="' . esc_attr( join( ' ', array_map( 'sanitize_html_class', $classes ) ) ) . '">' . hct_kses_svg( $svg ) . '</div>';
