# SENA WordPress theme

The SENA theme and SENA Content plugin convert the original `sena-watch` site into an editable WordPress catalogue. The original source folder is untouched.

## Client editing

- **Pages → Home / Warisan / Our Heritage / Specifications / Owner’s Guide / Contact:** edit the labelled content fields and media. Headings accept plain text; use a new line where a heading should break. The theme supplies the layout.
- **Pages → Home → Featured Watches:** choose and reorder homepage cards and rotating watches.
- **Pages → Contact → Frequently Asked Questions:** add, remove and reorder FAQs.
- **Watches:** manage each model/colour entry, photography, specifications and availability. Choose one watch model and collection. Add model/collection terms through their watch submenus.
- **Watches → Edit Watch → Buy Now URL:** set the destination for the single product-page Buy Now button. A blank URL hides it. Initial values point to `https://joinignite.com/`; replace them with the client's preferred destinations.
- **Watches → Coming Soon:** show preview cards and redirect the detail URL to the collection.
- **Site Settings:** manage the logo, shared office address, social links, popup content, policy destinations, footer and legacy slideshow. The copyright text supports `{year}`.
- **Site Settings → Product Page Content:** edit the shared product-page editorial sections.
- **Appearance → Menus:** manage main, footer Explore and footer Support navigation. Keep Collections as a parent with collection pages below it.
- **Media:** edit image alternative text and manage uploaded photography.

Use photography of the exact watch model and colour. Transparent full-watch renders work best for the catalogue/rotation; portrait lifestyle photographs work best for homepage cards. Enable dial/strap crops only for a sufficiently sharp render.

## Technical structure

- Theme: `wp-content/themes/sena`
- Content plugin: `wp-content/plugins/sena-content`
- Required editing dependency: Advanced Custom Fields PRO
- Watch URLs: `/watches/{watch-slug}/`
- ACF field definitions: Watch Information, Brand/Links/Shared Content, PDP Content, Footer Content, Featured Watches and FAQs are managed in **ACF → Field Groups**. Their existing field keys and names are preserved. Keep those keys/names when editing labels or settings: theme templates use them to retrieve saved content. Adding a field in ACF requires template work before that new field appears on the website.
- The remaining page content groups are registered by plugin `fields.php` and theme `inc/content-fields.json`. Database-managed groups take precedence over the PHP definitions, so team edits are not overwritten. PHP definitions remain fallbacks for fresh installations; deployment must carry the database or import the current ACF group exports.
- `inc/content-defaults.json` stores original fallback content. Current client content lives in the WordPress database.
- `Tools → SENA Setup` imports the original content on a fresh install. The importer preserves existing imported values and reuses attachments. It requires the active SENA theme and ACF PRO. It sets the front page, permalink structure and menus on its first successful run.
- Imported content and FAQs are bundled with the theme; the original `sena-watch` folder is not needed to render or re-import the theme.

Move the theme, content plugin, uploads and database together when deploying. Use the usual WordPress migration process to update stored domain URLs. ACF PRO licensing and updates remain managed by the site owner.

## Scope and verification

The site is a catalogue with external purchasing. It has no cart, checkout, payment processing, account system or contact submission form. Journal/policy/social placeholders from the original remain editable until final content is supplied.

Verified locally: PHP/JavaScript syntax; page and live watch responses; 404 response; Coming Soon redirect; local media/style/script responses; ACF FAQs/specifications/slides; homepage content editing; per-watch Buy Now URL changes; blank URL hiding; repeat import preserving edits and avoiding duplicate media.

Browser visual and interactive review remains necessary: browser/native computer-control surfaces were unavailable during this conversion. In particular, review desktop/mobile layout, navigation, search, sliders, colour switching and gallery controls in the running local site.
