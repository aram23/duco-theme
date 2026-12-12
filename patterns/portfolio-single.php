<?php
/**
 * Title: Portfolio: one wedding
 * Slug: duco/portfolio-single
 * Inserter: no
 * Description: A single wedding portfolio: back link, the couple's names, the meta line and the full gallery from the post content.
 *
 * @package Duco
 */

$duco_back = '<a href="' . esc_url( duco_portfolio_url() ) . '">← Alle bruiloften</a>';
?>
<!-- wp:group {"tagName":"article","align":"full","className":"duco-band duco-work duco-portfolio","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"paper","layout":{"type":"constrained","contentSize":"1312px"}} -->
<article class="wp-block-group alignfull duco-band duco-work duco-portfolio has-paper-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"duco-index","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group duco-index">
		<!-- wp:paragraph {"className":"duco-label duco-back"} -->
		<p class="duco-label duco-back"><?php echo $duco_back; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:post-date {"format":"F Y","className":"duco-label duco-label--soft"} /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"duco-work__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group duco-work__head">
		<!-- wp:post-title {"level":1,"fontSize":"x-large","className":"duco-portfolio__title"} /-->
		<!-- wp:post-excerpt {"moreText":"","className":"duco-soft duco-work__note duco-portfolio__where"} /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:separator {"className":"duco-rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity duco-rule"/>
	<!-- /wp:separator -->
	<!-- wp:post-content {"className":"duco-portfolio__content","layout":{"type":"constrained","contentSize":"1312px"}} /-->
	<!-- wp:paragraph {"className":"duco-label duco-back"} -->
	<p class="duco-label duco-back"><?php echo $duco_back; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<!-- /wp:paragraph -->
</article>
<!-- /wp:group -->
