<?php
/**
 * "Plates" gallery style.
 *
 * A core Gallery block with the "Plates" style is re-rendered on the front end
 * as the Selected work spread: photos sit in rows of two, alternating wide +
 * narrow and narrow + wide. "Plates" shows every photo whole, at its own
 * proportions; "Plates, cropped to even rows" crops them to the Figma row
 * heights (the Image block's Keep top/centre/bottom style picks the crop).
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

	$rows = '';
	foreach ( array_chunk( $figures, 2 ) as $i => $pair ) {
		$shape = 1 === count( $pair ) ? 'single' : ( 0 === $i % 2 ? 'wide-first' : 'narrow-first' );
		$tall  = 0 === $i % 2 ? 'tall' : 'short';
		$rows .= sprintf(
			'<div class="duco-plates__row duco-plates__row--%1$s duco-plates__row--%2$s">%3$s</div>',
			$shape,
			$tall,
			implode( '', $pair )
		);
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
