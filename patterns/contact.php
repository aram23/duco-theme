<?php
/**
 * Title: Contact: get in touch
 * Slug: duco/contact
 * Categories: duco, call-to-action
 * Keywords: contact, form, enquiry, get in touch
 * Viewport Width: 1440
 * Description: Black band with a short invitation and the get-in-touch form (Contact Form 7). No pricing, no booking.
 *
 * The email address is a placeholder (hello@duco.example). Replace it.
 *
 * @package Duco
 */

?>
<!-- wp:group {"tagName":"section","anchor":"contact","align":"full","className":"duco-band duco-contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section id="contact" class="wp-block-group alignfull duco-band duco-contact has-white-color has-black-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"className":"duco-split","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns duco-split">
		<!-- wp:column {"width":"41.67%","className":"duco-contact__intro"} -->
		<div class="wp-block-column duco-contact__intro" style="flex-basis:41.67%">
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Neem contact op</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"duco-on-dark"} -->
			<p class="duco-on-dark">Vertel me iets over jullie dag. Ik lees elk bericht zelf en reageer binnen een paar dagen.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"duco-on-dark duco-contact__alt"} -->
			<p class="duco-on-dark duco-contact__alt">Liever direct mailen? <a href="mailto:hello@duco.example">hello@duco.example</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"58.33%","className":"duco-contact__form"} -->
		<div class="wp-block-column duco-contact__form" style="flex-basis:58.33%">
			<!-- wp:shortcode -->
			[duco_enquiry_form]
			<!-- /wp:shortcode -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
