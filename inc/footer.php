<?php
/**
 * Footer: contact details, KvK number and a footer menu (patterns/footer-info.php).
 *
 * - The menu links to the privacy page (Settings → Privacy) and to a page
 *   with the slug "algemene-voorwaarden". A draft of that page is created
 *   once if it doesn't exist yet, so Duco only has to fill it in and publish.
 * - Footers saved in the Site Editor before this section existed get it
 *   added above the colophon, so nobody has to reset their footer.
 *
 * @package Duco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL for a footer page.
 *
 * @param string $which 'privacy' or 'terms'.
 * @return string
 */
function duco_footer_page_url( $which ) {
	if ( 'privacy' === $which ) {
		$id = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $id && get_post( $id ) && 'trash' !== get_post_status( $id ) ) {
			return get_permalink( $id );
		}
		return home_url( '/privacybeleid/' );
	}
	$page = get_page_by_path( 'algemene-voorwaarden' );
	return $page ? get_permalink( $page ) : home_url( '/algemene-voorwaarden/' );
}

// Create a draft "Algemene voorwaarden" page once.
add_action(
	'admin_init',
	function () {
		if ( get_option( 'duco_terms_page' ) || ! current_user_can( 'publish_pages' ) ) {
			return;
		}
		if ( ! get_page_by_path( 'algemene-voorwaarden', OBJECT, 'page' ) ) {
			wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'draft',
					'post_title'   => 'Algemene voorwaarden',
					'post_name'    => 'algemene-voorwaarden',
					'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Replace this text with your terms and conditions, then publish the page.', 'duco' ) . '</p><!-- /wp:paragraph -->',
				)
			);
		}
		update_option( 'duco_terms_page', 1, false );
	}
);

// Older saved footers: add the info block above the colophon.
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		static $has_info = false;
		$class = ' ' . ( isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '' ) . ' ';
		if ( false !== strpos( $class, ' duco-footer__info ' ) ) {
			$has_info = true;
			return $html;
		}
		if ( false === strpos( $class, ' duco-colophon ' ) || $has_info ) {
			return $html;
		}
		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'duco/footer-info' );
		if ( ! $pattern || empty( $pattern['content'] ) ) {
			return $html;
		}
		$has_info = true;
		return do_blocks( $pattern['content'] ) . $html;
	},
	10,
	2
);

// The contact column is the target of the form's fallback link
// ("Naar mijn gegevens"). Footers saved before it had an anchor get one.
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		$class = ' ' . ( isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '' ) . ' ';
		if ( false === strpos( $class, ' duco-footer__contact ' ) ) {
			return $html;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag() && null === $tags->get_attribute( 'id' ) ) {
			$tags->set_attribute( 'id', 'contactgegevens' );
		}
		return $tags->get_updated_html();
	},
	10,
	2
);
