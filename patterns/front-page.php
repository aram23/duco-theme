<?php
/**
 * Title: Front page sections
 * Slug: duco/front-page
 * Inserter: no
 * Description: Hero, Selected work, About, Weddings and Get in touch, in one go.
 *
 * The front page template inserts this one pattern instead of the four
 * sections separately. A pattern with a single top-level block is shown in
 * the Site Editor as a locked pattern (only text and image swaps), which
 * hides the Cover block's focal point and the Image block's crop styles.
 * Four top-level blocks are inserted as normal, fully editable blocks.
 *
 * @package Duco
 */

foreach ( array( 'hero', 'work', 'about', 'portfolios', 'contact' ) as $duco_section ) {
	include __DIR__ . '/' . $duco_section . '.php';
}
