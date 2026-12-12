<?php
/**
 * Title: Contact: get in touch
 * Slug: duco/contact
 * Categories: duco, call-to-action
 * Keywords: contact, form, enquiry, get in touch
 * Viewport Width: 1440
 * Description: Black band with an index line, a big "Get in touch." and the form (Contact Form 7). No pricing, no booking.
 *
 * @package Duco
 */

?>
<!-- wp:group {"tagName":"section","anchor":"contact","align":"full","className":"duco-band duco-contact","style":{"spacing":{"padding":{"top":"clamp(52px, 44.6px + 1.9vw, 72px)","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained","contentSize":"1312px"}} -->
<section id="contact" class="wp-block-group alignfull duco-band duco-contact has-white-color has-black-background-color has-text-color has-background" style="padding-top:clamp(52px, 44.6px + 1.9vw, 72px);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"duco-index","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group duco-index">
		<!-- wp:paragraph {"className":"duco-label"} -->
		<p class="duco-label">05 / Contact</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label duco-label--soft"} -->
		<p class="duco-label duco-label--soft">Aanvragen</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:separator {"className":"duco-rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity duco-rule"/>
	<!-- /wp:separator -->
	<!-- wp:columns {"className":"duco-contact__cols"} -->
	<div class="wp-block-columns duco-contact__cols">
		<!-- wp:column {"width":"27.3%","className":"duco-contact__intro"} -->
		<div class="wp-block-column duco-contact__intro" style="flex-basis:27.3%">
			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">Zeg het maar.</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"duco-on-dark"} -->
			<p class="duco-on-dark">Gaan jullie trouwen? Vertel me iets over jullie twee en de dag die jullie voor ogen hebben.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"48.2%","className":"duco-contact__form"} -->
		<div class="wp-block-column duco-contact__form" style="flex-basis:48.2%">
			<!-- wp:shortcode -->
			[duco_enquiry_form]
			<!-- /wp:shortcode -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
