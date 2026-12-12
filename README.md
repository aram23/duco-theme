# Duco: WordPress block theme

Black and white block theme for Duco, wedding photographer. It's a port of the approved homepage prototype: a full-bleed hero with the name set huge, an offset two-column gallery that opens full screen, a short "Hoe ik werk" note and a get-in-touch form. There's no pricing and no booking.

Requires WordPress 6.6+ and PHP 7.4+. The form needs **Contact Form 7**.

## Install

1. Copy this folder to `wp-content/themes/duco` (or zip it and upload under Appearance → Themes).
2. Activate **Duco**.
3. Install and activate **Contact Form 7**. On the next admin page load the theme creates a CF7 form called "Neem contact op" with the prototype's fields and wires it into the contact section.
4. Settings → Reading: a static front page isn't needed. `front-page.html` renders the one-page layout either way.

## Language: Dutch

All visitor-facing text is Dutch: the patterns (hero, work, about, contact, header, footer, 404) are written in Dutch, and the front end always outputs `<html lang="nl-NL">`.

- **Site Language:** set **Settings → General → Site Language** to **Nederlands**. That switches wp-admin, dates, pagination and Contact Form 7's own strings to Dutch, and makes WordPress load `languages/nl_NL.mo`.
- **Theme strings** in PHP and the lightbox labels use the `duco` text domain. The translations live in `languages/nl_NL.po` (source) and `languages/nl_NL.mo` (compiled). Edit the `.po` in Poedit or Loco Translate and recompile the `.mo` when strings change.
- **Contact form:** a new install creates the CF7 form in Dutch. An existing form that the theme created in English is switched to Dutch once, on the next admin page load, but only if its fields were never edited. An edited form is left alone; translate it under Contact → Contact Forms.
- **Site Editor:** templates or parts already customised in the Site Editor are stored in the database and override the theme files. If something still shows English after the update, open it in Appearance → Editor and choose "Reset" (or "Clear customisations").

## Structure

| Prototype section | Theme file | Built from |
| --- | --- | --- |
| Header (transparent over hero, solid after) | `parts/header.html` → `patterns/header.php` | Site Title + Navigation (anchor links) |
| Hero | `patterns/hero.php` | Cover block, H1, paragraph, button |
| Work, the "plates" spread | `patterns/work.php` + `inc/plates.php` | Core Gallery block with the **Plates** style |
| About / How I work | `patterns/about.php` | Columns, paragraphs, a facts grid |
| Get in touch | `patterns/contact.php` + `inc/contact-form.php` | Columns + `[duco_enquiry_form]` (CF7) |
| Footer | `parts/footer.html` → `patterns/footer.php` | Group; the year comes from a block binding |
| Lightbox, header state, current nav item | `assets/js/duco.js` | No dependencies |

Tokens live in `theme.json`, component CSS in `assets/css/duco.css`.

### Tokens

- **Palette:** black `#0a0a0a`, white `#ffffff`, grey `#8c8c8c`. Custom colours, gradients and the default palettes are switched off in the editor so the site stays monochrome. The tints the prototype uses for secondary text and hairlines sit in `settings.custom.tone` (`--wp--custom--tone--*`) and aren't offered as colours.
- **Type:** Archivo (variable width axis, set condensed at 62–85%) for display, Newsreader for text. Both are self-hosted in `assets/fonts` (latin + latin-ext, SIL Open Font License), so there are no Google Fonts requests.
- **Sizes:** `frame` 13, `small` 15, `base` 17, `medium` 18–20, `lede` 22–28, `x-large` 40–76, `colossal` 96–420 (the name).
- **Spacing:** `40` gutter `max(5vw,16px)`, `50` split gap, `60` band padding `clamp(56px,8vw,120px)`.
- A **Monochrome** duotone preset is available on images, for any colour file that slips through.

## The gallery ("Plates")

Duco edits it as a normal core Gallery block: add, remove, reorder, caption, alt text. With the **Plates** style selected, the front end re-renders it as the prototype's spread:

- photos alternate left/right in gallery order (1st, 3rd, 5th… left, 2nd, 4th… right)
- the right column starts lower
- every second photo in the left column is set at 78% width, pushed right
- each photo gets a frame number (`01A`, `02A`…) beside its caption
- clicking a photo opens the full-screen viewer (swipe, arrow keys, Prev/Next, Esc)

In the editor the gallery shows as a plain two-column grid.

## Contact form

`[duco_enquiry_form]` renders the theme's CF7 form. Edit fields, recipient (defaults to the site admin email) and messages under **Contact → Contactformulieren → Neem contact op**. Replies go straight to the sender, because the form sets `Reply-To: [your-email]`. Keep the wrapping `<div class="duco-form">` / `duco-field` markup if you edit the form, because the layout depends on it.

To use another CF7 form, replace the shortcode in the contact section with that form's own `[contact-form-7 …]` shortcode and add `html_class="duco-cf7"`.

Without CF7, logged-in admins see a note in the form slot and visitors see only the mailto line.

## Placeholders to replace before launch

- **All images** in `assets/images` are neutral grey placeholders labelled as such. Replace the hero and the gallery images with Duco's own photographs, with real alt text.
- **Gallery captions** are sample captions from the prototype.
- **"Hoe ik werk" copy** is sample text. The section carries a grey "Voorbeeldtekst…" line. Delete it once the real text is in.
- **Email** `hello@duco.example` in the contact section.
