<?php
/**
 * ACF block registration and helpers.
 *
 * @package HCStarter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'acf/blocks/default_block_version', 'hct_acf_default_block_version', 10, 2 );
function hct_acf_default_block_version( $version, $block ) {
	return 3;
}

add_filter( 'acf/settings/save_json', 'hct_acf_json_save_path' );
function hct_acf_json_save_path( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}

add_filter( 'acf/settings/load_json', 'hct_acf_json_load_paths' );
function hct_acf_json_load_paths( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}

add_action( 'init', 'hct_register_acf_blocks' );
function hct_register_acf_blocks() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	$blocks_dir = get_stylesheet_directory() . '/blocks';

	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}

	foreach ( glob( $blocks_dir . '/*/block.json' ) as $block_json ) {
		$block_dir = dirname( $block_json );

		if ( 0 === strpos( basename( $block_dir ), '_' ) ) {
			continue;
		}

		register_block_type( $block_dir );
	}
}

function hct_block_classes( array $block, $base_class = '' ) {
	$classes = $base_class ? preg_split( '/\s+/', $base_class ) : array();

	if ( ! empty( $block['className'] ) ) {
		$classes = array_merge( $classes, preg_split( '/\s+/', $block['className'] ) );
	}

	if ( ! empty( $block['align'] ) ) {
		$classes[] = 'align' . $block['align'];
	}

	if ( ! empty( $block['is_preview'] ) ) {
		$classes[] = 'is-preview';
	}

	return implode( ' ', array_map( 'sanitize_html_class', $classes ) );
}

function hct_block_anchor( array $block ) {
	if ( empty( $block['anchor'] ) ) {
		return '';
	}

	return ' id="' . esc_attr( sanitize_title( $block['anchor'] ) ) . '"';
}

function hct_block_wrapper_attributes( array $block, $base_class = '' ) {
	return hct_block_anchor( $block ) . ' class="' . esc_attr( hct_block_classes( $block, $base_class ) ) . '"';
}

function hct_svg_allowed_html() {
	return array(
		'svg'      => array(
			'aria-hidden'     => true,
			'aria-labelledby' => true,
			'class'           => true,
			'fill'            => true,
			'focusable'       => true,
			'height'          => true,
			'id'              => true,
			'role'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'viewbox'         => true,
			'viewBox'         => true,
			'width'           => true,
			'xmlns'           => true,
		),
		'g'        => array(
			'class'        => true,
			'clip-path'    => true,
			'fill'         => true,
			'id'           => true,
			'stroke'       => true,
			'stroke-width' => true,
			'transform'    => true,
		),
		'path'     => array(
			'class'           => true,
			'clip-rule'       => true,
			'd'               => true,
			'fill'            => true,
			'fill-rule'       => true,
			'id'              => true,
			'stroke'          => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'stroke-width'    => true,
			'transform'       => true,
		),
		'circle'   => array(
			'class'        => true,
			'cx'           => true,
			'cy'           => true,
			'fill'         => true,
			'id'           => true,
			'r'            => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'ellipse'  => array(
			'class' => true,
			'cx'    => true,
			'cy'    => true,
			'fill'  => true,
			'id'    => true,
			'rx'    => true,
			'ry'    => true,
		),
		'line'     => array(
			'class'        => true,
			'id'           => true,
			'stroke'       => true,
			'stroke-width' => true,
			'x1'           => true,
			'x2'           => true,
			'y1'           => true,
			'y2'           => true,
		),
		'polygon'  => array(
			'class'  => true,
			'fill'   => true,
			'id'     => true,
			'points' => true,
			'stroke' => true,
		),
		'polyline' => array(
			'class'  => true,
			'fill'   => true,
			'id'     => true,
			'points' => true,
			'stroke' => true,
		),
		'rect'     => array(
			'class'        => true,
			'fill'         => true,
			'height'       => true,
			'id'           => true,
			'rx'           => true,
			'ry'           => true,
			'stroke'       => true,
			'stroke-width' => true,
			'width'        => true,
			'x'            => true,
			'y'            => true,
		),
		'title'    => array(),
		'desc'     => array(),
		'defs'     => array(),
		'clippath' => array( 'id' => true ),
		'lineargradient' => array(
			'id'            => true,
			'gradientunits' => true,
			'x1'            => true,
			'x2'            => true,
			'y1'            => true,
			'y2'            => true,
		),
		'stop'     => array(
			'offset'     => true,
			'stop-color' => true,
			'stop-opacity' => true,
		),
	);
}

function hct_kses_svg( $svg ) {
	return wp_kses( $svg, hct_svg_allowed_html() );
}
