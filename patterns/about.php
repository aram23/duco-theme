<?php
/**
 * Title: About: hey, I'm Duco
 * Slug: duco/about
 * Categories: duco, about
 * Keywords: about, photographer, intro
 * Viewport Width: 1440
 * Description: Stone band with an index line, a portrait of Duco at work and a short introduction.
 *
 * The photograph is a placeholder. Replace it with a real one, with real alt text.
 *
 * @package Duco
 */

?>
<!-- wp:group {"tagName":"section","anchor":"about","align":"full","className":"duco-band duco-about","style":{"spacing":{"padding":{"top":"clamp(43px, 35.1px + 2.1vw, 65px)","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"stone","layout":{"type":"constrained","contentSize":"1312px"}} -->
<section id="about" class="wp-block-group alignfull duco-band duco-about has-stone-background-color has-background" style="padding-top:clamp(43px, 35.1px + 2.1vw, 65px);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"duco-index","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group duco-index">
		<!-- wp:paragraph {"className":"duco-label"} -->
		<p class="duco-label">03 / About</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label duco-label--soft"} -->
		<p class="duco-label duco-label--soft">The photographer</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:separator {"className":"duco-rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity duco-rule"/>
	<!-- /wp:separator -->
	<!-- wp:columns {"verticalAlignment":"center","className":"duco-profile"} -->
	<div class="wp-block-columns are-vertically-aligned-center duco-profile">
		<!-- wp:column {"verticalAlignment":"center","width":"44.8%","className":"duco-profile__photo"} -->
		<div class="wp-block-column is-vertically-aligned-center duco-profile__photo" style="flex-basis:44.8%">
			<!-- wp:image {"aspectRatio":"7/5","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo duco_placeholder( 'about.jpg' ); ?>" alt="Placeholder: replace with a photograph of Duco at work" style="aspect-ratio:7/5;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"43.45%","className":"duco-profile__intro"} -->
		<div class="wp-block-column is-vertically-aligned-center duco-profile__intro" style="flex-basis:43.45%">
			<!-- wp:heading {"className":"duco-about__title"} -->
			<h2 class="wp-block-heading duco-about__title">Hey, I’m Duco.</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"duco-soft","fontSize":"medium"} -->
			<p class="duco-soft has-medium-font-size">I’m a wedding photographer drawn to what happens when nobody’s posing: the shaky hands before the ceremony, the full-body laughs, the dance floor when it gets messy.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"duco-soft","fontSize":"medium"} -->
			<p class="duco-soft has-medium-font-size">I work in black and white to keep the focus on how it felt, not just how it looked.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
