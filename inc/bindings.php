<?php
/**
 * Block bindings: keeps the footer year current without anyone editing it.
 *
 * Usage in a paragraph:
 * {"metadata":{"bindings":{"content":{"source":"duco/year","args":{"format":"© %s Duco Photography"}}}}}
 *
 * @package Duco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		if ( ! function_exists( 'register_block_bindings_source' ) ) {
			return;
		}
		register_block_bindings_source(
			'duco/year',
			array(
				'label'              => __( 'Current year', 'duco' ),
				'get_value_callback' => function ( array $args ) {
					$format = isset( $args['format'] ) ? (string) $args['format'] : '%s';
					return esc_html( sprintf( $format, wp_date( 'Y' ) ) );
				},
			)
		);
	}
);
