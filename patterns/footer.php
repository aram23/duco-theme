<?php
/**
 * Title: Footer
 * Slug: duco/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: Black footer under a hairline: contact details and footer menu, then the colophon with wordmark, discipline and a back-to-top link.
 *
 * @package Duco
 */

?>
<!-- wp:group {"className":"duco-footer","style":{"spacing":{"padding":{"top":"0","bottom":"clamp(22px, 21.3px + 0.19vw, 26px)","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained","contentSize":"1312px"}} -->
<div class="wp-block-group duco-footer has-white-color has-black-background-color has-text-color has-background has-link-color" style="padding-top:0;padding-right:var(--wp--preset--spacing--40);padding-bottom:clamp(22px, 21.3px + 0.19vw, 26px);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:separator {"className":"duco-rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity duco-rule"/>
	<!-- /wp:separator -->
	<?php include __DIR__ . '/footer-info.php'; ?>
	<!-- wp:group {"className":"duco-colophon","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group duco-colophon">
		<!-- wp:site-title {"level":0,"className":"duco-logo duco-logo--footer"} /-->
		<!-- wp:paragraph {"className":"duco-label duco-label--soft duco-colophon__discipline"} -->
		<p class="duco-label duco-label--soft duco-colophon__discipline">Trouwfotografie</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label duco-colophon__top"} -->
		<p class="duco-label duco-colophon__top"><a href="#top">Terug naar boven</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
