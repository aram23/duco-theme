<?php
/**
 * Admin notice when Site Editor changes hide the theme's own layout.
 *
 * Once the front page template or the header/footer parts are saved in the
 * Site Editor, WordPress uses that saved copy instead of the theme's files.
 * Theme updates (a new design, a translation) then don't show on the site.
 * This notice says which ones are overridden and how to go back.
 *
 * @package Duco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Templates and parts of this theme that have a saved copy in the database.
 *
 * @return string[] Human-readable names.
 */
function duco_overridden_layout() {
	$names = array();

	$templates = get_block_templates( array( 'slug__in' => array( 'front-page', 'index', 'page' ) ), 'wp_template' );
	foreach ( $templates as $template ) {
		if ( 'custom' === $template->source && ! empty( $template->has_theme_file ) ) {
			$names[] = $template->title ? $template->title : $template->slug;
		}
	}

	$parts = get_block_templates( array( 'slug__in' => array( 'header', 'footer' ) ), 'wp_template_part' );
	foreach ( $parts as $part ) {
		if ( 'custom' === $part->source && ! empty( $part->has_theme_file ) ) {
			$names[] = $part->title ? $part->title : $part->slug;
		}
	}

	return array_unique( $names );
}

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && ! in_array( $screen->id, array( 'dashboard', 'themes' ), true ) ) {
			return;
		}
		$names = duco_overridden_layout();
		if ( ! $names ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s</p><p>%3$s <a href="%4$s">%5$s</a></p></div>',
			esc_html__( 'Duco theme:', 'duco' ),
			esc_html(
				sprintf(
					/* translators: %s: comma-separated list of template names. */
					__( 'these parts were saved in the Site Editor, so the site shows that saved copy instead of the theme\'s current design: %s.', 'duco' ),
					implode( ', ', $names )
				)
			),
			esc_html__( 'To get the theme version back, open each one in the Site Editor and choose "Reset" from its ⋮ menu. Any edits made there are lost.', 'duco' ),
			esc_url( admin_url( 'site-editor.php?p=/template' ) ),
			esc_html__( 'Open Templates', 'duco' )
		);
	}
);
