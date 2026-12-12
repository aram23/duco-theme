<?php
/**
 * Title: Work: selected work
 * Slug: duco/work
 * Categories: duco, gallery
 * Keywords: gallery, portfolio, work, plates
 * Viewport Width: 1440
 * Description: Index line, "Selected work." heading with a short note, then a gallery in the Plates style: rows of two (wide + narrow, then narrow + wide) with numbered captions. Opens full screen.
 *
 * Placeholder images and captions. Replace the images in the gallery with Duco's
 * own photographs (with real alt text). Order in the gallery = frame order.
 * Captions read "Title | Moment": the part after the bar is set small on the right.
 *
 * @package Duco
 */

$duco_plates = array(
	array( 'plate-01.jpg', 'De confettiregen | De ceremonie' ),
	array( 'plate-02.jpg', 'Onder de sluier | De portretten' ),
	array( 'plate-03.jpg', 'Volle bak | De dansvloer' ),
	array( 'plate-04.jpg', 'Even met z’n tweeën | Tussendoor' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"work","align":"full","className":"duco-band duco-work","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"paper","layout":{"type":"constrained","contentSize":"1312px"}} -->
<section id="work" class="wp-block-group alignfull duco-band duco-work has-paper-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"duco-index","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group duco-index">
		<!-- wp:paragraph {"className":"duco-label"} -->
		<p class="duco-label">02 / De galerij</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label duco-label--soft"} -->
		<p class="duco-label duco-label--soft">04 beelden&nbsp; /&nbsp; Monochroom</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"duco-work__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group duco-work__head">
		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size">Uitgelicht werk.</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"duco-soft duco-work__note"} -->
		<p class="duco-soft duco-work__note">Het mooiste zit in de momenten ertussen. Die plan je niet en die doe je niet over.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:separator {"className":"duco-rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity duco-rule"/>
	<!-- /wp:separator -->
	<!-- wp:gallery {"linkTo":"none","imageCrop":false,"className":"is-style-duco-plates"} -->
	<figure class="wp-block-gallery has-nested-images columns-default is-style-duco-plates">
	<?php foreach ( $duco_plates as $plate ) : ?>
		<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
		<figure class="wp-block-image size-large"><img src="<?php echo duco_placeholder( $plate[0] ); ?>" alt="Tijdelijke afbeelding voor een van Duco’s trouwfoto’s"/><figcaption class="wp-element-caption"><?php echo esc_html( $plate[1] ); ?></figcaption></figure>
		<!-- /wp:image -->
	<?php endforeach; ?>
	</figure>
	<!-- /wp:gallery -->
</section>
<!-- /wp:group -->
