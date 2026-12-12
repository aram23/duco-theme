<?php
/**
 * Title: Hero: name across a full-bleed photo
 * Slug: duco/hero
 * Categories: duco, banner
 * Keywords: hero, cover, name
 * Viewport Width: 1440
 * Description: Full-screen photograph with the name set huge across its dark floor, a one-line promise and a get-in-touch button.
 *
 * @package Duco
 */

?>
<!-- wp:cover {"url":"<?php echo duco_placeholder( 'hero.jpg' ); ?>","alt":"Tijdelijke afbeelding: vervang door een eigen foto van Duco, liefst met een donker onderste derde waar de naam op kan staan.","dimRatio":100,"customGradient":"linear-gradient(180deg,rgba(10,10,10,0) 55%,rgba(10,10,10,0.85) 100%)","focalPoint":{"x":0.5,"y":0.72},"minHeight":100,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"align":"full","className":"duco-hero","style":{"spacing":{"padding":{"top":"0","bottom":"clamp(20px, 3vw, 40px)","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left duco-hero has-white-color has-text-color" style="padding-top:0;padding-right:var(--wp--preset--spacing--40);padding-bottom:clamp(20px, 3vw, 40px);padding-left:var(--wp--preset--spacing--40);min-height:100vh"><img class="wp-block-cover__image-background" alt="Tijdelijke afbeelding: vervang door een eigen foto van Duco, liefst met een donker onderste derde waar de naam op kan staan." src="<?php echo duco_placeholder( 'hero.jpg' ); ?>" style="object-position:50% 72%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(180deg,rgba(10,10,10,0) 55%,rgba(10,10,10,0.85) 100%)"></span><div class="wp-block-cover__inner-container">
	<!-- wp:heading {"level":1,"className":"duco-hero__name","fontSize":"colossal"} -->
	<h1 class="wp-block-heading duco-hero__name has-colossal-font-size">Duco</h1>
	<!-- /wp:heading -->
	<!-- wp:group {"className":"duco-hero__row","style":{"spacing":{"blockGap":"12px 32px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group duco-hero__row">
		<!-- wp:paragraph {"className":"duco-hero__line"} -->
		<p class="duco-hero__line">Trouwfoto's in zwart-wit. Over wat er echt gebeurde, niet over wat er gepland stond.</p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Neem contact op</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
