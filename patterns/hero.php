<?php
/**
 * Title: Hero: weddings, unfiltered
 * Slug: duco/hero
 * Categories: duco, banner
 * Keywords: hero, cover, intro
 * Viewport Width: 1440
 * Description: Full-bleed photograph with an index line along the top, the two-line statement and a one-line promise along the bottom, and an "Explore the work" cue.
 *
 * @package Duco
 */

?>
<!-- wp:cover {"url":"<?php echo duco_placeholder( 'hero.jpg' ); ?>","alt":"Tijdelijke afbeelding: vervang door een eigen foto van Duco, liefst met een donker onderste derde waar de tekst op kan staan.","dimRatio":100,"customGradient":"linear-gradient(180deg,rgba(11,11,11,0.08) 0%,rgba(11,11,11,0.02) 43%,rgba(11,11,11,0.78) 100%)","focalPoint":{"x":0.5,"y":0.5},"contentPosition":"bottom left","isDark":true,"align":"full","className":"duco-hero","style":{"spacing":{"padding":{"top":"clamp(22px, 15.9px + 1.52vw, 38px)","bottom":"clamp(28px, 18.1px + 2.48vw, 54px)","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left duco-hero has-white-color has-text-color" style="padding-top:clamp(22px, 15.9px + 1.52vw, 38px);padding-right:var(--wp--preset--spacing--40);padding-bottom:clamp(28px, 18.1px + 2.48vw, 54px);padding-left:var(--wp--preset--spacing--40)"><img class="wp-block-cover__image-background" alt="Tijdelijke afbeelding: vervang door een eigen foto van Duco, liefst met een donker onderste derde waar de tekst op kan staan." src="<?php echo duco_placeholder( 'hero.jpg' ); ?>" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(180deg,rgba(11,11,11,0.08) 0%,rgba(11,11,11,0.02) 43%,rgba(11,11,11,0.78) 100%)"></span><div class="wp-block-cover__inner-container">
	<!-- wp:group {"className":"duco-index","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group duco-index">
		<!-- wp:paragraph {"className":"duco-label"} -->
		<p class="duco-label">01 / Het portfolio</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label"} -->
		<p class="duco-label">Zwart-wit&nbsp; /&nbsp; Bruiloften</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"duco-hero__message","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group duco-hero__message">
		<!-- wp:group {"className":"duco-hero__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group duco-hero__intro">
			<!-- wp:heading {"level":1,"className":"duco-hero__title","fontSize":"colossal"} -->
			<h1 class="wp-block-heading duco-hero__title has-colossal-font-size">Bruiloften.<br>Ongeremd.</h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"duco-hero__line"} -->
			<p class="duco-hero__line">Het luide, het stille en alles daartussen.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons {"className":"duco-hero__cue"} -->
		<div class="wp-block-buttons duco-hero__cue">
			<!-- wp:button {"className":"duco-cue duco-cue--down"} -->
			<div class="wp-block-button duco-cue duco-cue--down"><a class="wp-block-button__link wp-element-button" href="#work">Bekijk het werk</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
