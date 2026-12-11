# Duco: WordPress block theme

Black and white block theme for Duco, wedding photographer. It follows the Figma file **Duco — Wedding photography** (desktop frame 1440, mobile frame 390): a black masthead, a full-bleed hero, a "Selected work" gallery in rows of two that opens full screen, an About band and a get-in-touch form. There's no pricing and no booking.

Requires WordPress 6.6+ and PHP 7.4+. The form needs **Contact Form 7**.

## Install

1. Copy this folder to `wp-content/themes/duco` (or zip it and upload under Appearance → Themes).
2. Activate **Duco**.
3. Install and activate **Contact Form 7**. On the next admin page load the theme creates a CF7 form called "Get in touch" (name, email, message) and wires it into the contact section.
4. Settings → Reading: a static front page isn't needed. `front-page.html` renders the one-page layout either way.

## Structure

| Figma frame | Theme file | Built from |
| --- | --- | --- |
| Navigation (sticky black masthead) | `parts/header.html` → `patterns/header.php` | Site Title + paragraph + Navigation (anchor links) |
| Hero | `patterns/hero.php` | Cover block: index line, H1, paragraph, "Explore the work" button |
| Selected work | `patterns/work.php` + `inc/plates.php` | Core Gallery block with the **Plates** style |
| About Duco | `patterns/about.php` | Columns: image + heading and two paragraphs |
| Get in touch | `patterns/contact.php` + `inc/contact-form.php` | Columns + `[duco_enquiry_form]` (CF7) |
| Footer | `parts/footer.html` → `patterns/footer.php` | Separator, Site Title, two paragraphs |
| Lightbox, current nav item | `assets/js/duco.js` | No dependencies |

Tokens live in `theme.json`, component CSS in `assets/css/duco.css`. Fluid sizes interpolate linearly between the 390 and 1440 frames, so both match the Figma values exactly.

### Tokens

- **Palette:** Ink `#0b0b0b` (`black`), Paper white `#fafaf7` (`white`), Paper `#f6f6f3` (gallery band), Stone `#eaeae6` (About band), Grey `#54544f`. Text and hairline tints (`#0e0e0e`, `#4a4a47`, `#b2b2ad`, `#c2c2bd`, field `#131313`, rules at 20–30% alpha) sit in `settings.custom.tone` (`--wp--custom--tone--*`) and aren't offered as colours. Custom colours and gradients stay off in the editor.
- **Type:** Barlow Condensed Bold for display (uppercase), Inter 400/700 for text and the wordmark, IBM Plex Mono Medium for index lines, labels and buttons. All self-hosted in `assets/fonts` (latin + latin-ext, SIL Open Font License, from Fontsource), so there are no Google Fonts requests.
- **Display sizes:** hero 74→136, section heading 55→108, About 58→106, "Get in touch." 65→116 (mobile→desktop, px).
- **Spacing:** `40` gutter 20→64, `60`/`70` band top/bottom padding, content width 1312.
- The ↗ arrow is drawn as a CSS mask because the font subsets don't include U+2197. ↓ and ↑ come from the fonts.
- The wordmark adds the full stop in CSS: keep the site title as plain "Duco".

## The gallery ("Plates")

Duco edits it as a normal core Gallery block: add, remove, reorder, caption, alt text. With the **Plates** style selected, the front end re-renders it as the Figma spread:

- photos go in rows of two: wide + narrow, then narrow + wide, then repeat (a last odd photo runs full width)
- odd rows are taller (445/1312 of the width), even rows shorter (382/1312); photos are cropped to fill
- each caption gets a frame number (`01 /`, `02 /`…)
- write captions as **`Title | Moment`**: "The confetti rush | The ceremony" sets the title next to the number and the moment small on the right
- clicking a photo opens the full-screen viewer (swipe, arrow keys, Prev/Next, Esc)
- below 700px wide the rows stack into one column

The "04 frames / Monochrome" label above the gallery is plain text in the pattern: update the count if the number of photos changes.

In the editor the gallery shows as a plain two-column grid.

## Contact form

`[duco_enquiry_form]` renders the theme's CF7 form: Name, Email, Message and a "Send message" button. Edit fields, recipient (defaults to the site admin email) and messages under **Contact → Contact Forms → Get in touch**. Replies go straight to the sender, because the form sets `Reply-To: [your-email]`. Keep the `duco-form` / `duco-field` / `duco-submit-wrap` markup if you edit the form, because the layout depends on it.

Sites that already have the form from version 0.1 (with date, place and a "date is flexible" checkbox) are moved to the new three fields on the next admin page load, but only if the form was never edited. An edited form is left alone.

To use another CF7 form, replace the shortcode in the contact section with that form's own `[contact-form-7 …]` shortcode and add `html_class="duco-cf7"`.

Without CF7, logged-in admins see a note in the form slot and visitors see nothing there.

## Placeholders to replace before launch

- **All images** in `assets/images` are neutral grey placeholders labelled as such, cut to the Figma frame proportions. Replace the hero, the four gallery photos and the About portrait with Duco's own photographs, with real alt text.
- **Gallery captions** are the sample captions from the Figma file.
- **About copy** is the copy from the Figma file. Check it with Duco.
