<?php
/**
 * "Plates" gallery style.
 *
 * A core Gallery block with the "Plates" style is re-rendered on the front end
 * as the Selected work spread, in three columns (two on tablets, one on
 * phones). "Plates" shows every photo whole, at its own proportions, stacked
 * in three columns that are dealt left to right (01, 02, 03 across the top),
 * so mixed portrait and landscape photos leave no gaps. "Plates, cropped to
 * even rows" crops them all to 4:5 in plain rows of three (the Image block's
 * Keep top/centre/bottom style picks the crop).
 * Each photo gets a numbered caption ("01 /  Title") and
 * an optional moment on the right. Write the caption as "Title | Moment".
 *
 * Duco edits it as a normal gallery: add, remove, reorder, caption, alt text.
 * The lightbox in assets/js/duco.js reads the same markup.
 *
 * @package Duco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'render_block_core/gallery', 'duco_render_plates', 10, 2 );

/**
 * Rebuild a Plates-style gallery.
 *
 * @param string $html  Rendered gallery.
 * @param array  $block Parsed block.
 * @return string
 */
function duco_render_plates( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	$padded  = ' ' . $class . ' ';
	$cropped = false !== strpos( $padded, ' is-style-duco-plates-cropped ' );
	if ( ! $cropped && false === strpos( $padded, ' is-style-duco-plates ' ) ) {
		return $html;
	}

	$figures = array();

	foreach ( $block['innerBlocks'] as $inner ) {
		if ( 'core/image' !== $inner['blockName'] ) {
			continue;
		}

		$index  = count( $figures );
		$figure = render_block( $inner );

		$tags = new WP_HTML_Tag_Processor( $figure );
		if ( $tags->next_tag( 'figure' ) ) {
			$tags->add_class( 'duco-plate' );
			$tags->set_attribute( 'data-plate', (string) $index );
			// Gallery order, used when the columns fold into rows on tablets.
			$style = (string) $tags->get_attribute( 'style' );
			$tags->set_attribute( 'style', trim( $style . ( '' !== $style ? ';' : '' ) . '--duco-i:' . $index, ';' ) );
		}
		$figure = $tags->get_updated_html();

		// Split "Title | Moment" into its two parts.
		$caption = '';
		if ( preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#s', $figure, $m ) ) {
			$caption = $m[1];
			$figure  = preg_replace( '#<figcaption[^>]*>.*?</figcaption>#s', '', $figure, 1 );
		}
		$parts  = explode( '|', $caption, 2 );
		$title  = trim( $parts[0] );
		$moment = isset( $parts[1] ) ? trim( $parts[1] ) : '';

		$caption_html = sprintf(
			'<figcaption class="wp-element-caption duco-plate__meta"><span class="duco-plate__title"><span class="duco-frame">%1$s</span><span class="duco-plate__caption">%2$s</span></span>%3$s</figcaption>',
			esc_html( sprintf( '%02d /', $index + 1 ) ),
			$title,
			'' !== $moment ? '<span class="duco-plate__moment">' . $moment . '</span>' : ''
		);

		$pos = strrpos( $figure, '</figure>' );
		if ( false !== $pos ) {
			$figure = substr_replace( $figure, $caption_html . '</figure>', $pos, strlen( '</figure>' ) );
		}

		$figures[] = $figure;
	}

	if ( ! $figures ) {
		return $html;
	}

	if ( $cropped ) {
		// Even crops line up as plain rows of three.
		$rows = implode( '', $figures );
	} else {
		// Whole photos: deal them into three stacked columns.
		$cols = array( '', '', '' );
		foreach ( $figures as $i => $figure ) {
			$cols[ $i % 3 ] .= $figure;
		}
		$rows = '<div class="duco-plates__col">' . implode( '</div><div class="duco-plates__col">', $cols ) . '</div>';
	}

	$classes = array( 'duco-plates', 'is-style-duco-plates' );
	if ( $cropped ) {
		$classes[] = 'duco-plates--cropped';
	}
	if ( ! empty( $block['attrs']['align'] ) ) {
		$classes[] = 'align' . sanitize_html_class( $block['attrs']['align'] );
	}

	return sprintf(
		'<div class="%1$s" data-duco-plates>%2$s</div>',
		esc_attr( implode( ' ', $classes ) ),
		$rows
	);
}
