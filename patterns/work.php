<?php
/**
 * Title: Work: offset plate spread
 * Slug: duco/work
 * Categories: duco, gallery
 * Keywords: gallery, portfolio, work, plates
 * Viewport Width: 1440
 * Description: "Recent weddings" heading with a note, then a gallery in the Plates style: an offset two-column spread with frame numbers that opens full screen.
 *
 * Placeholder images and captions. Replace the images in the gallery with Duco's
 * own photographs (with real alt text). Order in the gallery = frame order:
 * 1st, 3rd, 5th… photos go in the left column, 2nd, 4th… in the right.
 *
 * @package Duco
 */

$duco_plates = array(
	array( 'plate-01.jpg', 'De stoet, meteen na de ceremonie' ),
	array( 'plate-02.jpg', 'Bladschaduw op baksteen, vlak voor het diner' ),
	array( 'plate-03.jpg', 'De geloften, vanaf het middenpad' ),
	array( 'plate-04.jpg', 'Samen naar buiten' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"work","align":"full","className":"duco-band duco-work","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section id="work" class="wp-block-group alignfull duco-band duco-work" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"duco-work__head","style":{"spacing":{"blockGap":"16px 40px","margin":{"bottom":"clamp(32px, 5vw, 64px)"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group duco-work__head" style="margin-bottom:clamp(32px, 5vw, 64px)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Recente bruiloften</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"duco-soft"} -->
		<p class="duco-soft">Een handvol beelden van eerdere trouwdagen. Klik op een foto om hem schermvullend te zien.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:gallery {"linkTo":"none","imageCrop":false,"className":"is-style-duco-plates"} -->
	<figure class="wp-block-gallery has-nested-images columns-default is-style-duco-plates">
	<?php foreach ( $duco_plates as $plate ) : ?>
		<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
		<figure class="wp-block-image size-large"><img src="<?php echo duco_placeholder( $plate[0] ); ?>" alt="Tijdelijke afbeelding voor een van Duco's trouwfoto's"/><figcaption class="wp-element-caption"><?php echo esc_html( $plate[1] ); ?></figcaption></figure>
		<!-- /wp:image -->
	<?php endforeach; ?>
	</figure>
	<!-- /wp:gallery -->
</section>
<!-- /wp:group -->
