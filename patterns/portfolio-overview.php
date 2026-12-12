<?php
/**
 * Title: Portfolio overview
 * Slug: duco/portfolio-overview
 * Inserter: no
 * Description: The /portfolio/ page: index line, "Bruiloften." and every wedding portfolio, newest first, with paging.
 *
 * @package Duco
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"duco-band duco-portfolios duco-portfolios--all","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"paper","layout":{"type":"constrained","contentSize":"1312px"}} -->
<section class="wp-block-group alignfull duco-band duco-portfolios duco-portfolios--all has-paper-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"duco-index","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group duco-index">
		<!-- wp:paragraph {"className":"duco-label"} -->
		<p class="duco-label">Portfolio</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label duco-label--soft"} -->
		<p class="duco-label duco-label--soft">Volledige reportages</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"duco-work__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group duco-work__head">
		<!-- wp:heading {"level":1,"fontSize":"x-large"} -->
		<h1 class="wp-block-heading has-x-large-font-size">Bruiloften.</h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"duco-soft duco-work__note"} -->
		<p class="duco-soft duco-work__note">Hele dagen, van begin tot eind. Kies een bruiloft om alle foto’s te zien.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:separator {"className":"duco-rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity duco-rule"/>
	<!-- /wp:separator -->
	<?php echo duco_portfolio_cards( 12, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</section>
<!-- /wp:group -->
