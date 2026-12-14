# Duco: WordPress block theme

Black and white block theme for Duco, wedding photographer. It follows the Figma file **Duco — Wedding photography** (desktop frame 1440, mobile frame 390): a black masthead, a full-bleed hero, a "Selected work" gallery in two columns that opens full screen, an About band and a get-in-touch form. There's no pricing and no booking.

Requires WordPress 6.6+ and PHP 7.4+. The form needs **Contact Form 7**.

## Install

1. Copy this folder to `wp-content/themes/duco` (or zip it and upload under Appearance → Themes).
2. Activate **Duco**.
3. Install and activate **Contact Form 7**. On the next admin page load the theme creates a CF7 form called "Neem contact op" (name, email, message, in Dutch) and wires it into the contact section.
4. Settings → Reading: a static front page isn't needed. `front-page.html` renders the one-page layout either way.

## Language: Dutch

All visitor-facing text is Dutch, and the front end always outputs `<html lang="nl-NL">`.

- **Visitors always get Dutch.** On the front end the theme loads its own Dutch strings (lightbox and slider buttons, the Portfolio's archive title) and sets the skip link and the 404 tab title in Dutch, whatever the Site Language is. wp-admin keeps the admin's language.
- **Site Language:** still set **Settings → General → Site Language** to **Nederlands**. That switches wp-admin, dates, pagination and Contact Form 7's own strings to Dutch, and loads `languages/nl_NL.mo`.
- **Theme strings** in PHP (admin notes, block style labels, pattern titles, `theme.json` preset names) and the lightbox labels use the `duco` text domain. Translations live in `languages/nl_NL.po` (source) and `languages/nl_NL.mo` (compiled). Edit the `.po` in Poedit or Loco Translate and recompile when strings change.
- **Contact form:** a new install creates the form in Dutch. A form the theme created in English (either earlier release) is switched to Dutch once, on the next admin page load, but only if its fields were never edited. A Dutch form from the previous release gets the new optional "Datum en locatie" field the same way; its recipient, subject and messages are left as they are.
- **Site Editor:** templates or parts customised in the Site Editor live in the database and override the theme files. If something still shows English, open it in Appearance → Editor and reset it.
- **Display headings** were chosen to fit the same widths as the English: "Bruiloften. / Ongeremd." fits on one line per word down to 320px, "Zeg het maar." stays on one line on mobile, and "Hé, Duco hier." fits the About column on desktop.

## Structure

| Figma frame | Theme file | Built from |
| --- | --- | --- |
| Navigation (sticky black masthead) | `parts/header.html` → `patterns/header.php` | Site Title + paragraph + Navigation (anchor links) |
| Hero | `patterns/hero.php` | Cover block: H1, paragraph, "Explore the work" button |
| Selected work | `patterns/work.php` + `inc/plates.php` | Core Gallery block with the **Plates** style |
| About Duco | `patterns/about.php` | Columns: image + heading and two paragraphs |
| Get in touch | `patterns/contact.php` + `inc/contact-form.php` | Columns + `[duco_enquiry_form]` (CF7) |
| Footer | `parts/footer.html` → `patterns/footer.php` | Separator, Site Title, two paragraphs |
| Lightbox, current nav item | `assets/js/duco.js` | No dependencies |

Tokens live in `theme.json`, component CSS in `assets/css/duco.css`. Fluid sizes interpolate linearly between the 390 and 1440 frames, so both match the Figma values exactly.

### Tokens

- **Palette:** Ink `#0b0b0b` (`black`), Paper white `#fafaf7` (`white`), Paper `#f6f6f3` (gallery band), Stone `#eaeae6` (About band), Grey `#54544f`. Text and hairline tints (`#0e0e0e`, `#4a4a47`, `#b2b2ad`, `#c2c2bd`, field `#131313`, rules at 20–30% alpha, form field lines at 42%, placeholder `#8a8a85`) sit in `settings.custom.tone` (`--wp--custom--tone--*`) and aren't offered as colours. Custom colours and gradients stay off in the editor.
- **Type:** Barlow Condensed Bold for display (uppercase), Inter 400/700 for text and the wordmark, IBM Plex Mono Medium for labels, frame numbers and buttons. All self-hosted in `assets/fonts` (latin + latin-ext, SIL Open Font License, from Fontsource), so there are no Google Fonts requests.
- **Display sizes:** hero 74→136, "Zeg het maar." 65→116, section headings (and About, page titles) 44→64 (mobile→desktop, px). Only the hero and the contact heading are set big, so the photos carry the page. On phones narrower than 390px the hero and contact headings shrink with the screen (19vw and 17vw) so they never overflow.
- **Sections** carry no index line (no "02 / De galerij" numbering): the heading names the section, and the frame numbers on the photos are the only numbering.
- **Spacing:** `40` gutter 20→64, `60`/`70` band top/bottom padding, content width 1312.
- The ↗ arrow is drawn as a CSS mask because the font subsets don't include U+2197. ↓ and ↑ come from the fonts.
- The wordmark adds the full stop in CSS: keep the site title as plain "Duco".

## The gallery ("Plates")

Duco edits it as a normal core Gallery block: add, remove, reorder, caption, alt text. With the **Plates** style selected, the front end re-renders it as the Figma spread:

- photos go in two columns (01, 02 across the top), packed by `assets/js/duco.js` so portrait and landscape photos stack without gaps. The markup stays in gallery order, so keyboard and screen-reader users meet the photos 01, 02, 03… Without JavaScript they sit in plain rows of two
- in a long gallery (7 photos or more, so a whole wedding) a landscape photo runs the full width after every run of four or more photos, to break the rhythm. This picks itself from the photos' proportions; reorder the gallery to choose which landscape photos get it
- every photo is shown whole, at its own proportions. Choose the **Plates, cropped to even rows** style instead to crop them all to 4:5 in even rows of three
- each caption gets a frame number (`01 /`, `02 /`…). Photos without a caption get no caption line
- write captions as **`Title | Moment`**: "The confetti rush | The ceremony" sets the title next to the number and the moment small on the right
- clicking a photo opens the full-screen viewer (swipe, arrow keys, Prev/Next, Esc)
- below 900px wide the photos sit in rows of two, below 700px in one column
- on phones under 380px the menu shows only Portfolio and Contact; Werk and Over mij are sections of the same page


### Choosing the crop

The front page template inserts its four sections as one multi-block pattern (`patterns/front-page.php`), so in the Site Editor they are normal blocks: the hero is a Cover block, the gallery a Gallery block, the About photo an Image block. (A single-block pattern would be shown locked, with only text and image swaps.)


With the cropped gallery style, gallery photos are cropped to fixed shapes, and the About photo always is. By default the crop keeps the centre of the photo. To keep the top or bottom instead (say, so heads aren't cut off), select the image in **Appearance → Editor → Templates → Front Page** and pick **Keep top**, **Keep centre** or **Keep bottom** under **Styles** in the right sidebar. The hero photo uses the Cover block's **Focal point** picker instead, which can be set anywhere.

In the editor the gallery shows as a plain three-column grid.

## Footer: contact details and footer menu

Above the colophon the footer has two columns (`patterns/footer-info.php`):

- **Contact**: name, address, email, phone and **KvK number**. These are placeholders ("Straatnaam 00", "KvK 00000000"): replace them in **Appearance → Editor → Patterns → Template parts → Footer**.
- **Informatie**: a small menu with **Privacybeleid** (the page set under **Settings → Privacy**) and **Algemene voorwaarden** (the page with the slug `algemene-voorwaarden`; the theme creates it once as a draft). Both pages must be **published** for the links to work.

Footers saved in the Site Editor before this existed get the two columns added automatically (`inc/footer.php`).

## Contact form

`[duco_enquiry_form]` renders the theme's CF7 form: Naam, E-mail, an optional Datum en locatie, Bericht and a "Verstuur bericht" button. The date is optional on purpose: it lets Duco check availability in his first reply, without turning the form into a booking form. Edit fields, recipient (defaults to the site admin email) and messages under **Contact → Contactformulieren → Neem contact op**. Replies go straight to the sender, because the form sets `Reply-To: [your-email]`. Keep the `duco-form` / `duco-field` / `duco-submit-wrap` markup if you edit the form, because the layout depends on it.

Sites that already have the form from version 0.1 (with date, place and a "date is flexible" checkbox) are moved to the new three fields on the next admin page load, but only if the form was never edited. An edited form is left alone.

To use another CF7 form, replace the shortcode in the contact section with that form's own `[contact-form-7 …]` shortcode and add `html_class="duco-cf7"`.

Without CF7 (or before an admin has loaded wp-admin once, which creates the form), visitors never see an empty column: the slot shows "Het formulier is even niet beschikbaar…" with a "Naar mijn gegevens" button that jumps to the contact details in the footer. Logged-in admins also see a note on installing CF7.

## Placeholders to replace before launch

- **All images** in `assets/images` are neutral grey placeholders labelled as such, cut to the Figma frame proportions. Replace the hero, the four gallery photos and the About portrait with Duco's own photographs, with real alt text.
- **Gallery captions** are the sample captions from the Figma file.
- **About copy** is the copy from the Figma file. Check it with Duco.

## The site doesn't look like the preview

Work down this list:

1. **Is the right copy active?** Appearance → Themes should show **Duco 0.2.1** (or later) as active. If an older copy of the theme is also installed (for example a `duco` folder next to `duco-theme`), delete the old one so there is only one "Duco".
2. **Is the code up to date?** With cPanel Git Version Control, a clone doesn't follow `main` on its own: open the repository under Manage → Pull or Deploy and click **Update from Remote** after every merge.
3. **Saved Site Editor changes.** If the front page template or the header/footer were ever saved in the Site Editor, WordPress shows that saved copy instead of the theme's files, so later theme updates don't appear. The theme shows a yellow notice on the Dashboard and Themes screens when that's the case. Fix: Appearance → Editor → Templates (and Patterns → Template parts), open Front Page, Header and Footer, ⋮ → **Reset**.
4. **Contact Form 7** must be installed and active, otherwise the form slot is empty.
5. **Site title** (Settings → General) should be just "Duco". The wordmark adds the full stop.
6. **WordPress 6.6 or newer.** Older versions can't read this theme's `theme.json` and fall back to default fonts and colours.
7. **Caching.** Purge any caching plugin or host cache (LiteSpeed, WP Rocket…) and hard-refresh the browser.

A fresh install with those steps matches the screenshots: the photos stay grey placeholders until you replace them.

## Wedding portfolios

Complete weddings live apart from the curated "Uitgelicht werk" gallery, as their own post type (**Portfolio's** in the wp-admin menu).

To add one:

1. **Portfolio's → Portfolio toevoegen.**
2. **Title:** the couple, e.g. "Anna & Tom".
3. The page starts with an empty gallery in the Plates style. Click **Uploaden** or **Mediabibliotheek** and add all the photos. Captions work as on the homepage ("Title | Moment"), and every photo opens in the full-screen viewer.
4. In the sidebar, set the **Omslagfoto** (cover on the overview) and the **Samenvatting** (excerpt), used as the meta line, e.g. "Kasteel Doorwerth · juni 2026".
5. **Publiceren.**

Where they show up:

- **/portfolio/**: overview of all weddings, newest first, covers cropped to 4:5 in even rows of three (two on tablets, one on phones). The crop keeps the upper part of a portrait cover, so pick a cover whose subject sits in the middle or upper half (`templates/archive-duco_portfolio.html` → `patterns/portfolio-overview.php`).
- **/portfolio/anna-tom/**: one wedding with its full gallery, followed by the contact form (`templates/single-duco_portfolio.html` → `patterns/portfolio-single.php`).
- **Homepage**: "04 / Bruiloften", right under "Over mij", is a sideways slider with every published wedding, newest first (`patterns/portfolios.php`). On tablets and desktop, covers share one height and keep their own proportions. On phones they use the overview's 4:5 crop, one at a time with the next one peeking in; swipe, scroll, use the Vorige/Volgende buttons, or focus the row and use the arrow keys. No autoplay. It stays hidden until the first portfolio is published. If the front page was saved in the Site Editor before this section existed, the slider is still added under "Over mij" automatically (and the old three-card block is left out), so there's no need to reset the template.
- **Menu**: "Portfolio" sits between "Werk" and "Over mij".

Permalinks are refreshed automatically the first time the theme version changes. If /portfolio/ gives a 404 anyway, open Settings → Permalinks and click Save.
