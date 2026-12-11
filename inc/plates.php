<?php
/**
 * "Plates" gallery style.
 *
 * A core Gallery block with the "Plates" style is re-rendered on the front end
 * as the prototype's offset two-column spread: photos alternate left/right,
 * the right column starts lower, every second photo in the left column is set
 * narrower and pushed right, and each photo gets a frame number (01A, 02A…).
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
	if ( false === strpos( ' ' . $class . ' ', ' is-style-duco-plates ' ) ) {
		return $html;
	}

	$columns = array(
		'l' => '',
		'r' => '',
	);
	$index   = 0;
	$left    = 0;

	foreach ( $block['innerBlocks'] as $inner ) {
		if ( 'core/image' !== $inner['blockName'] ) {
			continue;
		}

		$side   = ( 0 === $index % 2 ) ? 'l' : 'r';
		$figure = render_block( $inner );
		$frame  = sprintf( '%02dA', $index + 1 );

		$tags = new WP_HTML_Tag_Processor( $figure );
		if ( $tags->next_tag( 'figure' ) ) {
			$tags->add_class( 'duco-plate' );
			if ( 'l' === $side && 1 === $left % 2 ) {
				$tags->add_class( 'duco-plate--inset' );
			}
			$tags->set_attribute( 'data-plate', (string) $index );
		}
		$figure = $tags->get_updated_html();

		$frame_html = '<span class="duco-frame">' . esc_html( $frame ) . '</span>';
		if ( preg_match( '#<figcaption[^>]*>.*?</figcaption>#s', $figure ) ) {
			$figure = preg_replace(
				'#(<figcaption[^>]*>)(.*?)(</figcaption>)#s',
				'$1<span class="duco-plate__caption">$2</span>' . $frame_html . '$3',
				$figure,
				1
			);
		} else {
			$pos = strrpos( $figure, '</figure>' );
			if ( false !== $pos ) {
				$figure = substr_replace(
					$figure,
					'<figcaption class="wp-element-caption"><span class="duco-plate__caption"></span>' . $frame_html . '</figcaption></figure>',
					$pos,
					strlen( '</figure>' )
				);
			}
		}

		$columns[ $side ] .= $figure;
		if ( 'l' === $side ) {
			++$left;
		}
		++$index;
	}

	if ( 0 === $index ) {
		return $html;
	}

	$classes = array( 'duco-plates', 'is-style-duco-plates' );
	if ( ! empty( $block['attrs']['align'] ) ) {
		$classes[] = 'align' . sanitize_html_class( $block['attrs']['align'] );
	}

	return sprintf(
		'<div class="%1$s" data-duco-plates><div class="duco-plates__col duco-plates__col--l">%2$s</div><div class="duco-plates__col duco-plates__col--r">%3$s</div></div>',
		esc_attr( implode( ' ', $classes ) ),
		$columns['l'],
		$columns['r']
	);
}
