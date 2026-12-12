<?php
/**
 * Title: Portfolios: slider of whole weddings (homepage)
 * Slug: duco/portfolios
 * Categories: duco, gallery
 * Keywords: portfolio, weddings, reportage
 * Viewport Width: 1440
 * Description: Index line, "Hele bruiloften." with a note, every published wedding portfolio in a sideways slider, and a link to the overview. Hidden until the first portfolio is published.
 *
 * @package Duco
 */

?>
<!-- wp:group {"tagName":"section","anchor":"portfolios","align":"full","className":"duco-band duco-portfolios duco-portfolios--home","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"paper","layout":{"type":"constrained","contentSize":"1312px"}} -->
<section id="portfolios" class="wp-block-group alignfull duco-band duco-portfolios duco-portfolios--home has-paper-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"duco-index","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group duco-index">
		<!-- wp:paragraph {"className":"duco-label"} -->
		<p class="duco-label">04 / Bruiloften</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label duco-label--soft"} -->
		<p class="duco-label duco-label--soft">Volledige reportages</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"duco-work__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group duco-work__head">
		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size">Hele bruiloften.</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"duco-soft duco-work__note"} -->
		<p class="duco-soft duco-work__note">Van de eerste koffie tot de laatste dans. Blader door de bruiloften en kies er een om de hele dag te zien.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:separator {"className":"duco-rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity duco-rule"/>
	<!-- /wp:separator -->
	<?php echo duco_portfolio_cards( 100, false, 'slider' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<!-- wp:group {"className":"duco-slider__foot","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group duco-slider__foot">
		<!-- wp:buttons {"className":"duco-portfolios__more"} -->
		<div class="wp-block-buttons duco-portfolios__more">
			<!-- wp:button {"className":"duco-cue duco-cue--ink"} -->
			<div class="wp-block-button duco-cue duco-cue--ink"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( duco_portfolio_url() ); ?>">Alle bruiloften</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
