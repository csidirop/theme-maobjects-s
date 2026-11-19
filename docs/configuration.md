# MAObjects S configuration guide

[Back to the README](../README.md)

Configure each site under **Theme → Edit theme settings**. The options below
supplement Omeka's native navigation, search settings, and resource-page blocks.

## Header and banner

- **Logo:** upload an image to replace the text site title. The site title supplies
  its alternative text.
- **Header subtitle / position:** optional plain text below or beside the branding.
- **Header search:** choose the search toggle, an advanced item-search link, or
  no header search. The toggle uses Omeka's search form and any module override.
- **Top navigation depth:** `0` includes all levels; `1` includes top-level links;
  `2` also includes their children. Parent pages remain linked.
- **Banner:** upload an image, choose its vertical position, and provide alternative
  text. Leave alternative text empty for a decorative image.
- **Banner visibility:** all pages, homepage only, all except the homepage, or
  hidden. The homepage follows Omeka's configured page, falling back to the first
  linked page.
- **Banner height:** accepts nonnegative `px`, `em`, `rem`, `vh`, `vw`, `vmin`, `vmax`, or
  `%` lengths, plus `0` and `auto`. Empty means natural image height. CSS functions
  such as `calc()` and invalid values are ignored.
- **Banner height for mobile devices:** applies at widths up to 640 pixels.
  Empty inherits the desktop setting; `auto` restores natural height.

### Navigation and keyboard behavior

- Menu links come from the site's **Navigation** tab.
- At widths up to 800 pixels, **Menu** opens navigation below the branding.
- Dropdowns retain a link to their parent page.
- Escape closes a dropdown and returns focus to its trigger; a second Escape
  closes the mobile menu.
- Opening search focuses its input; Escape closes it and restores button focus.
- Navigation and search remain available without JavaScript.

## Footer

Footer settings are grouped under **Branding**, **Link columns**, and
**Legal and social links**.

- **Layout:** full-width background, content aligned with the page, and columns
  stacked on small screens. The optional gradient follows the Classic theme.
- **Logos:** the University of Mannheim and library logos appear by default.
  Upload a replacement or uncheck **Show footer logo** to hide a slot. Clearing
  the upload restores its bundled logo.
- **Logo details:** each slot has a label, alternative text, and destination.
  Clearing the destination leaves it unlinked; update the alternative text when
  changing an image.
- **Link columns:** up to three columns with plain-text titles and labels.
  Empty columns are omitted.
- **Footer Content:** optional HTML below the columns. The default is
  “Powered by Omeka S”; clearing it hides the row. Image-only HTML is supported.
  Review saved content when upgrading: older versions ignored this setting.
- **Legal links:** the university privacy link is provided by default. Add an
  imprint after creating its public page; clearing the field hides the links.
- **Social icons:** individual HTTP(S) URLs for Instagram, Facebook, LinkedIn,
  TikTok, YouTube, and Mastodon. Empty or unsupported URLs hide the icon;
  links open in the same tab and have accessible names.

### Footer link format

Use one `"url":"label"` pair per line in link columns and legal links:

```text
"/page/imprint":"Imprint"
"/page/about":"About this project"
"/item":"Browse items"
"https://www.bib.uni-mannheim.de/":"University Library"
"mailto:project@example.org":"Contact"
```

- A leading slash resolves within the current Omeka S site, including its
  installation subdirectory. Use a full URL for another site.
- When migrating Classic configuration, change page paths such as `/imprint`
  to `/page/imprint` and check that the destination exists and is public.
- Escape quotation marks in labels: `"/page/about":"About \"Our project\""`.
- Legacy lists with HTML line breaks or encoded quotes are accepted.
- Invalid entries, unsupported schemes, network-relative URLs (`//example.org`),
  and paths traversing outside the site are omitted.
- Destination availability is not checked automatically.

## Browse and search

### Results and layouts

- A single resource-template filter uses its resource-class name as the item
  browse heading, falling back to the template label if no class is assigned.
  The duplicate template filter is hidden; other active filters remain visible.
- Items, item sets, Hierarchy item results, and browse-preview blocks share
  result-card styling. Locale filtering and preview component choices remain active.
- Lists alternate backgrounds and place thumbnails beside text. Missing images
  leave no empty thumbnail slot; grids reflow with the available width.
- **Show resource class labels in browse results** adds a muted label at the
  upper right. Narrow lists and grid cards give it its own line. Enabled by
  default; records without a class omit the label.
- Card descriptions are limited to 300 characters, including an ellipsis,
  ending at a word boundary where possible.
- When available, Yiddish titles appear below main titles with right-to-left
  direction. Both titles link to the record; hiding preview headings hides both.
- **Layout for Browse Pages** offers a fixed grid/list or a toggle with either
  default. The `browse_layout` query parameter survives sorting and pagination.
- Toggle mode works with a GET form without JavaScript. With JavaScript, the
  switch retains focus and announces its pressed state.
- Preview switches affect only their block and are hidden without JavaScript.
- A single results page shows the count; multiple pages include navigation
  and the result range. Item sets expose native sort options too.

### Search context and filter removal

- Other filtered item pages and filtered item-set browse pages use
  **Search results** as the heading.
  Ordinary browsing keeps **Items** or **Item sets**; collection pages retain
  their collection heading. Sorting or paging alone does not count as a search.
- Active filters appear beneath the heading with muted field names and emphasized
  values. Long values and multiple filters wrap on small screens.
- Exact URI and resource filters can display readable labels for any property,
  using public values on public items in the current site. Resource titles retain
  their numeric ID; missing labels retain the original value.
- Lookups are independent of pagination and other active filters. Authority URLs
  are never fetched; literal values and other operators keep native presentation.
- Each native filter value has an accessible × link. It removes that condition,
  preserves other filters, sorting, page size, layout, and collection scope,
  and restarts pagination at page one. These links work without JavaScript.
- Repeated property conditions and class/template/item-set selections can be
  removed individually. Unrecognized module filter types remain visible without
  a remove link.
- Displayed labels do not replace the query's saved URI, ID, or literal value.
  Sorting, pagination, and Advanced search retain those original values.

### Quick search scope

These are **site settings**, rather than theme settings:

- **Settings → Search → Search type:** choose **This site** or **All sites**.
- **Search resources:** choose items, site pages, and/or item sets.
- With **This site** and only **Items** selected, Omeka skips the intermediate
  overview and opens item results directly.
- Multiple selected resource types keep the grouped sitewide overview.

### Advanced search

- Field sections use aligned, left-hand labels and responsive controls.
- Property conditions have lightly shaded backgrounds to group the property,
  operator, value, and remove button.
- AND/OR rows, item-set choices, and optional NumericDataTypes controls wrap
  on small screens. Add/remove buttons are secondary to the Search action.
- The theme styles Omeka's native form. Templates, JavaScript, field options,
  query values, module fields, and submission behavior remain with Omeka/modules.

## Metadata and resource pages

- Configure blocks for items, item sets, and media through Omeka's resource-page
  settings. Each view provides one main configurable region.
- AdvancedResourceTemplate property groups are supported when the module is
  available; standard metadata output remains the fallback.
- **Boolean value display:** choose True/False, Yes/No, or accessible checkmark/X icons.
- **Show metadata output links:** enabled by default on individual item,
  item-set, and media pages. Browse and search lists, including Hierarchy
  results, hide these links. Disable when another module supplies equivalent controls.
- JSON-LD uses Omeka's public API. Omeka S 4.1+ also offers RDF/XML, Turtle,
  N3, and N-Triples where supported; no export module is required.
- Resource pages link to that resource's representation. These outputs contain
  metadata; original files, citations, CSV/bulk exports, and Classic RSS/Atom
  endpoints are separate integrations.

### Holdings and access

- Work, Manuscript, and Printed Book pages show `yido:institution`, `yido:place`,
  and `yido:callNumber` as a table when all three have the same nonzero value count.
- Values are paired by their saved order. Editors must keep the institution,
  place, and shelfmark entries aligned; equal counts cannot verify the pairing.
- Enter multiple shelfmarks for one institution in a single value, for example
  `M 8; R 10`.
- Missing properties or unequal counts retain separate metadata lists. Digital
  copies and collection context remain separate.
- On narrow screens, each holding stacks its institution above place and shelfmarks.

## Fonts and stylesheets

- Palette: Mannheim blue `#00325d` and light blue `#abb8ca`.
- Body text: 18 pixels with a 1.5 line height. Standard controls have a
  2.5rem minimum height; header search and footer text use compact sizes.
- Font order: `myriad-pro`, bundled **DejaVu Sans 2.37**, then system fonts.
  Myriad Pro must be supplied by the installation; it is not bundled or loaded.
- DejaVu regular, bold, oblique, and bold oblique retain Latin combining marks,
  Greek, and Hebrew/Yiddish characters. See the [font licence](../asset/fonts/DejaVu-LICENSE.txt).
- `lang="el"`, `lang="grc"`, `lang="he"`, and `lang="yi"`, including regional
  tags, explicitly use DejaVu Sans. Use `class="transliteration"` on a complete
  transliterated value so its letters and combining marks share a font.
- Font rules do not change direction; retain appropriate `dir` attributes.
  Icon fonts, monospace code, and third-party notices keep their own treatment.

The layout loads these stylesheets in order:

| Source | Output | Purpose |
| --- | --- | --- |
| `asset/sass/style.scss` | `asset/css/style.css` | Original Center Row styles. |
| `asset/sass/maobjects.scss` | `asset/css/maobjects.css` | Mannheim overrides from `_maobjects.scss`, including mobile rules. |

- Keep project overrides in `_maobjects.scss`; it imports shared variables
  without duplicating Center Row's CSS.
- Run the [README's build commands](../README.md#development) after Sass changes
  and include the generated CSS.
- For installation-specific CSS, the optional [CSS Editor module](https://omeka.org/s/modules/CSSEditor/)
  can supply overrides.
