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

### Creation and publication

- Publication places (`yido:placeOfPublication`), creation places
  (`yido:placeOfCreation`), and printers/publishers (`yido:publisher`) link to
  matching items on full witness records and Work-page transmission previews.
- Creators (`dcterms:creator`, `yido:creator`), authors (`yido:author`),
  compilers (`yido:compiler`), and editors (`yido:redactor`) use the same links.
- All Yiddish name variants are linked too: `yido:publisherYiddish`,
  `yido:creatorYiddish`, `yido:authorYiddish`, `yido:compilerYiddish`, and
  `yido:redactorYiddish`. Links apply wherever these values are displayed in
  witness records, Work facts, or transmission previews. Yiddish text retains
  its language and right-to-left direction.
- Every non-date field in **Creation and publication** is linkable. Creation
  and publication dates, including Jewish dates, keep their existing display.
- An adjacent arrow opens the HTTP(S) authority record when available.
- Each search matches the same property using its authority URI, linked resource
  ID, or stored text. Creation, publication, and holdings places remain distinct;
  names likewise search their own property, separately for each role,
  vocabulary, and Yiddish variant.
- Different authority IDs and unlinked spelling variants are not merged.
- Native exact search trims query input. Leading whitespace or trailing
  newlines in saved names can prevent a match; the theme does not clean metadata.
- Item-search context uses role-specific names for these fields and holdings
  institutions/places, for example **Holding place: Veitshöchheim**. Only positive
  exact/resource filters for these supported fields get the custom names; other
  properties and operators keep native names. Shared value resolution, styling,
  and individual filter-removal links remain active.

### Features

- Yes/no values for Catchwords, Illustrations, Initials / capital letters,
  Glosses, Marginalia, and Rubrications link to matching items.
- The checkmark/cross display and accessible search labels remain. Feature
  links have no hover underline or focus outline.
- No matches explicitly recorded false values; missing metadata and descriptive
  notes are excluded. Special features and descriptive Marginalia remain text.
- Results show one readable filter, for example **Illustrations: Yes**. Its ×
  removes the complete feature condition while retaining other filters and sort
  settings. Advanced search retains the underlying native conditions; edited
  or extended property queries show those conditions individually.

### Holdings and access

- Work, Manuscript, and Printed Book pages show `yido:institution`, `yido:place`,
  and `yido:callNumber` as a table when all three have the same nonzero value count.
- Values are paired by their saved order. Editors must keep the institution,
  place, and shelfmark entries aligned; equal counts cannot verify the pairing.
- Enter multiple shelfmarks for one institution in one value, with one shelfmark
  per line: `M 8`, then a newline, then `R 10`. Unix and Windows line endings
  are supported. Each line stays in the same cell; it does not create a new row.
- Missing properties or unequal counts retain separate metadata lists. Digital
  copies and collection context remain separate.
- On narrow screens, each holding stacks its institution above place and shelfmarks.
- Institution and place names link to matching items in the current site using
  the saved authority URI, linked resource ID, or literal name. An adjacent arrow
  opens an HTTP(S) authority record. Different authority IDs stay distinct even
  when their labels are similar.
- Links and shelfmark line breaks also work in the separate-list fallback;
  saved values and annotations are preserved.
- Shelfmarks use native **is exactly** search for the complete saved field plus
  an institution filter. No additional module is required. Multiline shelfmarks
  form one link searching the whole field; native visibility, sorting, and
  pagination apply.
- Database comparison rules determine matches. No normalization or per-line
  comparison is added; different multiline groupings can miss a match. Omeka
  trims search input, so saved trailing newlines may also require editorial cleanup.
- Institution and shelfmark filters apply independently to the result item;
  they do not prove that the two values belong to the same holdings row.
- Ambiguously assigned shelfmarks remain plain text until metadata is corrected.
  A sole institution is unambiguous even in the separate-list fallback.
- Exact shelfmarks such as `Opp. 8° 1103(19)` do not match `(20)`. See the
  [data audit and deferred volume proposal](../DEV.md#shelfmark-search-decision-2026-12-10).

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
