<?php
/**
 * Title: Footer
 * Slug: duco/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: Black strip with the copyright (year updates itself) and a get-in-touch link.
 *
 * @package Duco
 */

$home = trailingslashit( home_url() );
?>
<!-- wp:group {"className":"duco-footer","style":{"spacing":{"padding":{"top":"28px","bottom":"36px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"black","fontSize":"small","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group duco-footer has-black-background-color has-background has-link-color has-small-font-size" style="padding-top:28px;padding-right:var(--wp--preset--spacing--40);padding-bottom:36px;padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"12px 32px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"duco/year","args":{"format":"© %s Duco Fotografie"}}}}} -->
		<p>© Duco Fotografie</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph -->
		<p><a href="<?php echo esc_url( $home . '#contact' ); ?>">Neem contact op</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
