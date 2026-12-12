<?php
/**
 * Title: Header
 * Slug: duco/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Name on the left, three anchor links on the right. Transparent over the hero, solid white once you scroll past it.
 *
 * @package Duco
 */

$home = trailingslashit( home_url() );
?>
<!-- wp:group {"className":"duco-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group duco-header" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:site-title {"level":0,"className":"duco-logo"} /-->
	<!-- wp:navigation {"overlayMenu":"never","className":"duco-nav","ariaLabel":"Hoofdmenu","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"right"}} -->
		<!-- wp:navigation-link {"label":"Werk","url":"<?php echo esc_url( $home . '#work' ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"Over mij","url":"<?php echo esc_url( $home . '#about' ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"Contact","url":"<?php echo esc_url( $home . '#contact' ); ?>","kind":"custom","isTopLevelLink":true} /-->
	<!-- /wp:navigation -->
</div>
<!-- /wp:group -->
