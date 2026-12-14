<?php
/**
 * Wedding portfolios: one post per wedding, separate from the curated gallery.
 *
 * Each portfolio has a title (the couple), an excerpt used as the meta line
 * ("Venue · June 2026"), a featured image (the cover on the overview) and a
 * full gallery in the content, which opens in the same full-screen viewer.
 *
 * Overview: /portfolio/ (templates/archive-duco_portfolio.html)
 * Single:   /portfolio/<name>/ (templates/single-duco_portfolio.html)
 * Homepage slider: patterns/portfolios.php, hidden while there are none.
 *
 * @package Duco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DUCO_PORTFOLIO = 'duco_portfolio';

add_action(
	'init',
	function () {
		register_post_type(
			DUCO_PORTFOLIO,
			array(
				'labels'        => array(
					'name'               => __( 'Portfolios', 'duco' ),
					'singular_name'      => __( 'Portfolio', 'duco' ),
					'menu_name'          => __( 'Portfolios', 'duco' ),
					'add_new'            => __( 'New portfolio', 'duco' ),
					'add_new_item'       => __( 'Add portfolio', 'duco' ),
					'edit_item'          => __( 'Edit portfolio', 'duco' ),
					'new_item'           => __( 'New portfolio', 'duco' ),
					'view_item'          => __( 'View portfolio', 'duco' ),
					'all_items'          => __( 'All portfolios', 'duco' ),
					'search_items'       => __( 'Search portfolios', 'duco' ),
					'not_found'          => __( 'No portfolios yet.', 'duco' ),
					'not_found_in_trash' => __( 'No portfolios in the trash.', 'duco' ),
					'featured_image'     => __( 'Cover photo', 'duco' ),
					'set_featured_image' => __( 'Set cover photo', 'duco' ),
				),
				'description'   => __( 'Complete wedding reportages, one per couple.', 'duco' ),
				'public'        => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-format-gallery',
				'menu_position' => 5,
				'has_archive'   => 'portfolio',
				'rewrite'       => array(
					'slug'       => 'portfolio',
					'with_front' => false,
				),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				// A new portfolio starts as one empty gallery in the Plates style.
				'template'      => array(
					array(
						'core/gallery',
						array(
							'className' => 'is-style-duco-plates',
							'linkTo'    => 'none',
						),
					),
				),
			)
		);
	},
	5
);

/*
 * Theme updates arrive by git pull, not by switching themes, so flush the
 * permalink rules once whenever the post type is new to this site.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'duco_portfolio_rewrite' ) !== DUCO_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'duco_portfolio_rewrite', DUCO_VERSION, true );
		}
	},
	99
);

/**
 * URL of the portfolio overview, for links in patterns.
 *
 * @return string
 */
function duco_portfolio_url() {
	$url = get_post_type_archive_link( DUCO_PORTFOLIO );
	return $url ? $url : home_url( '/portfolio/' );
}

// The homepage slider disappears until the first portfolio is published.
// The overview page keeps showing, with its own "no portfolios yet" line.
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
		if ( false === strpos( ' ' . $class . ' ', ' duco-portfolios ' ) || false !== strpos( ' ' . $class . ' ', ' duco-portfolios--all ' ) ) {
			return $html;
		}
		$count = wp_count_posts( DUCO_PORTFOLIO );
		return ( $count && $count->publish > 0 ) ? $html : '';
	},
	10,
	2
);

/**
 * Block markup for a grid (or slider) of portfolio cards.
 *
 * @param int    $per_page Number of portfolios.
 * @param bool   $inherit  Follow the page's own query (overview with pagination).
 * @param string $variant  'grid' or 'slider' (one sideways row, see duco.js).
 * @return string
 */
function duco_portfolio_cards( $per_page, $inherit, $variant = 'grid' ) {
	if ( 'slider' === $variant ) {
		$class = 'duco-slider';
	} else {
		$class = 'duco-portfolio-grid duco-portfolio-grid--' . ( $inherit ? '2' : '3' );
	}

	$query = wp_json_encode(
		array(
			'queryId'   => $inherit ? 21 : 22,
			'query'     => array(
				'perPage'  => (int) $per_page,
				'pages'    => 0,
				'offset'   => 0,
				'postType' => DUCO_PORTFOLIO,
				'order'    => 'desc',
				'orderBy'  => 'date',
				'inherit'  => (bool) $inherit,
			),
			'className' => $class,
		)
	);

	$html  = '<!-- wp:query ' . $query . ' -->';
	$html .= '<div class="wp-block-query ' . esc_attr( $class ) . '">';
	$html .= '<!-- wp:post-template {"className":"duco-cards"} -->';
	$html .= '<!-- wp:group {"className":"duco-card","layout":{"type":"default"}} --><div class="wp-block-group duco-card">';
	$html .= '<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large","className":"duco-card__photo"} /-->';
	$html .= '<!-- wp:group {"className":"duco-card__meta","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} --><div class="wp-block-group duco-card__meta">';
	// On the overview the cards sit right under the page's h1; in the
	// homepage slider they sit under the section's h2.
	$html .= '<!-- wp:post-title {"level":' . ( $inherit ? 2 : 3 ) . ',"isLink":true,"className":"duco-card__title"} /-->';
	$html .= '<!-- wp:post-excerpt {"moreText":"","excerptLength":14,"className":"duco-card__where"} /-->';
	$html .= '</div><!-- /wp:group -->';
	$html .= '</div><!-- /wp:group -->';
	$html .= '<!-- /wp:post-template -->';
	if ( $inherit ) {
		$html .= '<!-- wp:query-pagination {"className":"duco-pager","layout":{"type":"flex","justifyContent":"space-between"}} -->';
		$html .= '<!-- wp:query-pagination-previous {"label":"' . esc_attr__( 'Newer', 'duco' ) . '"} /--><!-- wp:query-pagination-next {"label":"' . esc_attr__( 'Older', 'duco' ) . '"} /-->';
		$html .= '<!-- /wp:query-pagination -->';
		$html .= '<!-- wp:query-no-results --><!-- wp:paragraph {"className":"duco-soft"} --><p class="duco-soft">' . esc_html__( 'No portfolios yet. More soon.', 'duco' ) . '</p><!-- /wp:paragraph --><!-- /wp:query-no-results -->';
	}
	$html .= '</div><!-- /wp:query -->';
	return $html;
}

/*
 * Front pages saved in the Site Editor keep their own copy of the sections,
 * so a theme update can't add the slider to them. Instead:
 * - the old "three newest" teaser (saved before 0.4.0) no longer renders;
 * - the slider is added right after "Over mij", unless the saved page already
 *   has it (inserted by hand, or through the duco/front-page pattern).
 */
function duco_front_page_has_slider() {
	global $_wp_current_template_content;
	$content = (string) $_wp_current_template_content;
	return false !== strpos( $content, 'duco-portfolios--home' ) || false !== strpos( $content, '"slug":"duco/front-page"' );
}

add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( ! is_front_page() ) {
			return $html;
		}
		$class = ' ' . ( isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '' ) . ' ';

		// Legacy teaser: replaced by the slider under "Over mij".
		if ( false !== strpos( $class, ' duco-portfolios ' ) && false === strpos( $class, ' duco-portfolios--home ' ) && false === strpos( $class, ' duco-portfolios--all ' ) ) {
			return '';
		}

		static $added = false;
		if ( $added || false === strpos( $class, ' duco-about ' ) || duco_front_page_has_slider() ) {
			return $html;
		}
		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'duco/portfolios' );
		if ( ! $pattern || empty( $pattern['content'] ) ) {
			return $html;
		}
		$added = true;
		return $html . do_blocks( $pattern['content'] );
	},
	20,
	2
);
