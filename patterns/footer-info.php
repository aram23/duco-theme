<?php
/**
 * Title: Footer: contact details and footer menu
 * Slug: duco/footer-info
 * Categories: footer
 * Inserter: no
 * Description: Two columns above the colophon: contact details with the KvK number, and a small menu with Privacybeleid and Algemene voorwaarden. The details are placeholders: replace them in Appearance → Editor → Patterns → Footer.
 *
 * Also added automatically to footers saved in the Site Editor before this
 * section existed (see inc/footer.php).
 *
 * @package Duco
 */

$duco_privacy = duco_footer_page_url( 'privacy' );
$duco_terms   = duco_footer_page_url( 'terms' );
?>
<!-- wp:group {"className":"duco-footer__info","layout":{"type":"default"}} -->
<div class="wp-block-group duco-footer__info">
	<!-- wp:group {"anchor":"contactgegevens","className":"duco-footer__col duco-footer__contact","layout":{"type":"default"}} -->
	<div id="contactgegevens" class="wp-block-group duco-footer__col duco-footer__contact">
		<!-- wp:paragraph {"className":"duco-label duco-label--soft"} -->
		<p class="duco-label duco-label--soft">Contact</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-footer__text"} -->
		<p class="duco-footer__text">Duco Trouwfotografie<br>Straatnaam 00<br>0000 AA Plaatsnaam</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-footer__text"} -->
		<p class="duco-footer__text"><a href="mailto:hallo@voorbeeld.nl">hallo@voorbeeld.nl</a><br><a href="tel:+31600000000">+31 6 00 00 00 00</a></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"duco-label duco-label--soft duco-footer__kvk"} -->
		<p class="duco-label duco-label--soft duco-footer__kvk">KvK 00000000</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"duco-footer__col","layout":{"type":"default"}} -->
	<div class="wp-block-group duco-footer__col">
		<!-- wp:paragraph {"className":"duco-label duco-label--soft"} -->
		<p class="duco-label duco-label--soft">Informatie</p>
		<!-- /wp:paragraph -->
		<!-- wp:navigation {"overlayMenu":"never","className":"duco-footer__menu","ariaLabel":"Footermenu","layout":{"type":"flex","orientation":"vertical"}} -->
			<!-- wp:navigation-link {"label":"Privacybeleid","url":"<?php echo esc_url( $duco_privacy ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Algemene voorwaarden","url":"<?php echo esc_url( $duco_terms ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:separator {"className":"duco-rule duco-footer__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity duco-rule duco-footer__rule"/>
<!-- /wp:separator -->
