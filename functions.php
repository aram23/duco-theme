<?php
/**
 * Duco theme setup.
 *
 * Design tokens (colour, type, spacing) live in theme.json.
 * Component CSS lives in assets/css/duco.css, behaviour in assets/js/duco.js.
 *
 * @package Duco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DUCO_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require_once get_template_directory() . '/inc/plates.php';
require_once get_template_directory() . '/inc/contact-form.php';
require_once get_template_directory() . '/inc/bindings.php';
require_once get_template_directory() . '/inc/overrides-notice.php';
require_once get_template_directory() . '/inc/portfolios.php';
require_once get_template_directory() . '/inc/footer.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'duco', get_template_directory() . '/languages' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/duco.css' );
		// Photos are the product: make sure large originals stay sharp in the lightbox.
		add_image_size( 'duco-plate', 1600, 0 );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		// Version by file date as well, so a theme update (or a git pull on the
		// server) never leaves visitors on a cached stylesheet or script.
		$ver = function ( $file ) {
			$time = filemtime( get_theme_file_path( $file ) );
			return DUCO_VERSION . ( $time ? '.' . $time : '' );
		};
		wp_enqueue_style( 'duco', get_theme_file_uri( 'assets/css/duco.css' ), array(), $ver( 'assets/css/duco.css' ) );
		wp_enqueue_script(
			'duco',
			get_theme_file_uri( 'assets/js/duco.js' ),
			array(),
			$ver( 'assets/js/duco.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		// Lightbox labels, translated through the theme's text domain.
		wp_localize_script(
			'duco',
			'ducoL10n',
			array(
				'viewer'      => __( 'Photo viewer', 'duco' ),
				'close'       => __( 'Close', 'duco' ),
				'prev'        => __( 'Prev', 'duco' ),
				'next'        => __( 'Next', 'duco' ),
				'prevPhoto'   => __( 'Previous photo', 'duco' ),
				'nextPhoto'   => __( 'Next photo', 'duco' ),
				'viewLarge'   => __( 'View larger:', 'duco' ),
				'photo'       => __( 'photo', 'duco' ),
				'prevWedding' => __( 'Previous wedding', 'duco' ),
				'nextWedding' => __( 'Next wedding', 'duco' ),
				'weddings'    => __( 'Weddings', 'duco' ),
			)
		);
	}
);

/**
 * The site is Dutch: always announce it as nl-NL on the front end, so screen
 * readers, browsers and search engines get it right even before Settings →
 * General → Site Language is set to Nederlands.
 */
add_filter(
	'language_attributes',
	function ( $output ) {
		if ( is_admin() ) {
			return $output;
		}
		if ( false !== strpos( $output, 'lang=' ) ) {
			return preg_replace( '/lang="[^"]*"/', 'lang="nl-NL"', $output );
		}
		return trim( $output . ' lang="nl-NL"' );
	}
);

/**
 * Visitors always get Dutch, whatever Settings → General → Site Language says.
 * The theme's own strings (lightbox and slider buttons) load the bundled
 * nl_NL translation on the front end, and the few core strings a visitor can
 * see are set in Dutch here. wp-admin keeps the admin's own language.
 * Setting Site Language to Nederlands is still best: it also covers dates,
 * pagination and Contact Form 7's own messages.
 */
add_action(
	'after_setup_theme',
	function () {
		$locale = determine_locale();
		if ( is_admin() || 0 === strpos( $locale, 'nl' ) ) {
			return;
		}
		// Filed under the current locale, so lookups in that locale find it.
		load_textdomain( 'duco', get_template_directory() . '/languages/nl_NL.mo', $locale );
	},
	11
);

add_filter(
	'gettext',
	function ( $translation, $text, $domain ) {
		if ( 'default' !== $domain || is_admin() || 0 === strpos( determine_locale(), 'nl' ) ) {
			return $translation;
		}
		$dutch = array(
			'Skip to content' => 'Direct naar de inhoud',
			'Page not found'  => 'Pagina niet gevonden',
		);
		return isset( $dutch[ $text ] ) ? $dutch[ $text ] : $translation;
	},
	10,
	3
);

/**
 * Block styles and pattern category.
 */
add_action(
	'init',
	function () {
		register_block_style(
			'core/gallery',
			array(
				'name'        => 'duco-plates',
				'label'       => __( 'Plates (three columns)', 'duco' ),
			)
		);
		register_block_style(
			'core/gallery',
			array(
				'name'        => 'duco-plates-cropped',
				'label'       => __( 'Plates, cropped to even rows', 'duco' ),
			)
		);
		// Crop choice for photos cropped to a fixed shape (gallery, About).
		foreach (
			array(
				'duco-crop-top'    => __( 'Keep top', 'duco' ),
				'duco-crop-center' => __( 'Keep centre', 'duco' ),
				'duco-crop-bottom' => __( 'Keep bottom', 'duco' ),
			) as $duco_style => $duco_label
		) {
			register_block_style(
				'core/image',
				array(
					'name'        => $duco_style,
					'label'       => $duco_label,
				)
			);
		}
		register_block_style(
			'core/button',
			array(
				'name'        => 'duco-fill',
				'label'       => __( 'Filled', 'duco' ),
			)
		);
		register_block_pattern_category(
			'duco',
			array( 'label' => __( 'Duco', 'duco' ) )
		);
	}
);

/**
 * Helper for patterns: URL of a bundled placeholder image.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function duco_placeholder( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}
