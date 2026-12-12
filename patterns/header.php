<?php
/**
 * Title: Header
 * Slug: duco/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Black masthead: wordmark on the left, the discipline in the middle, three anchor links on the right. Stays at the top while you scroll.
 *
 * @package Duco
 */

$home = trailingslashit( home_url() );
?>
<!-- wp:group {"className":"duco-header","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"16px"}},"backgroundColor":"black","textColor":"white","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group duco-header has-white-color has-black-background-color has-text-color has-background" style="padding-top:0;padding-right:var(--wp--preset--spacing--40);padding-bottom:0;padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:site-title {"level":0,"className":"duco-logo"} /-->
	<!-- wp:paragraph {"className":"duco-label duco-header__discipline"} -->
	<p class="duco-label duco-header__discipline">Onafhankelijke trouwfotografie</p>
	<!-- /wp:paragraph -->
	<!-- wp:navigation {"overlayMenu":"never","className":"duco-nav","ariaLabel":"Hoofdmenu","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
		<!-- wp:navigation-link {"label":"Werk","className":"duco-nav__work","url":"<?php echo esc_url( $home . '#work' ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"Portfolio","url":"<?php echo esc_url( duco_portfolio_url() ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"Over mij","url":"<?php echo esc_url( $home . '#about' ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"Contact","url":"<?php echo esc_url( $home . '#contact' ); ?>","kind":"custom","className":"duco-nav__cta","isTopLevelLink":true} /-->
	<!-- /wp:navigation -->
</div>
<!-- /wp:group -->
