# MAObjects S developer notes

## Paths

Paths below are relative to the theme root.

| File | Purpose |
| --- | --- |
| [view/common/resource-values.phtml](view/common/resource-values.phtml) | Chooses the view based on the item's resource class. |
| [view/common/work-resource-values.phtml](view/common/work-resource-values.phtml) | Work metadata and transmission previews. |
| [view/common/witness-resource-values.phtml](view/common/witness-resource-values.phtml) | Full metadata for Manuscripts, Printed Books, and Single Works within either type. |
| [view/common/resource-values-list.phtml](view/common/resource-values-list.phtml) | Standard metadata output, including the fallback. |
| [view/common/resource-further-information.phtml](view/common/resource-further-information.phtml) | Additional metadata and compact collection memberships for all item classes. |
| [view/common/resource-parent-links.phtml](view/common/resource-parent-links.phtml) | Parent navigation beneath the item class badge. |
| [view/common/metadata-search-filters.phtml](view/common/metadata-search-filters.phtml) | Onheyb field-name overrides; delegates value resolution and rendering to the shared search-filter template. |
| [helper/MetadataBrowseValue.php](helper/MetadataBrowseValue.php) | Selected metadata browse links and exact shelfmark links, shared by Work and witness renderers. |
| [view/common/holdings-fields.phtml](view/common/holdings-fields.phtml) | Holdings rows paired by editorial order; multiline shelfmarks remain in a single cell. |
| [view/common/resource-page-block-layout/linked-resources.phtml](view/common/resource-page-block-layout/linked-resources.phtml) | Hides the generic incoming-links block for the five custom item classes. |
| [view/omeka/site/item/show.phtml](view/omeka/site/item/show.phtml) | Main item title, Yiddish title, and resource-class badge. |
| [asset/sass/_maobjects.scss](asset/sass/_maobjects.scss) | Custom styling, including mobile rules. |

## Adding or moving metadata

**New properties still appear automatically under “Further information.”**
The named sections use explicit field lists, so a new property needs a code change only if it should appear in a particular section.

- For Manuscript and Printed Book sections, edit `$witnessSections` in `witness-resource-values.phtml`. Move or add a `term => label` entry there. Empty fields and sections are hidden automatically.
- For the short Work facts, edit `$workFields` in `work-resource-values.phtml`.  Add newly rendered Work properties to `$handledWorkTerms` too, so they do not repeat under “Further information.” Only mark properties as handled when the custom view actually renders them.
- Transmission previews show only **Titles and Content** and **Creation and publication**. Their field list is `$witnessPreviewSections` in the Work view. Change the full record and preview lists separately when needed.

Creator values from `dcterms:creator` appear under **Creation and publication** on witness records and in their Work-page transmission previews.

## Linked records

The links come from Omeka metadata; item IDs are not hardcoded in the views.

| Relationship | Property on the source record |
| --- | --- |
| Work → Manuscript | `yido:manuscripts` |
| Work → Printed Book | `yido:printedEditions` |
| Genizah → Printed Book | `yido:content` |
| Manuscript → Single Work in Manuscript | `yido:content` |
| Printed Book → Single Work in Printed Book | `yido:content` |
| Single Work → Containing manuscript or printed book | `yido:isPartOf` |
| Reprint → Earlier printed book | `yido:reprintOf` |

Manuscript and Printed Book pages show a **Work: …** link beneath the class badge. This follows incoming `yido:manuscripts` / `yido:printedEditions` from a Work. Single Works show **Contained in: …** there, resolving both the parent's `yido:content` and their own `yido:isPartOf`, with each parent shown once by item ID. Direct Work relationships on Single Works also appear there. Work pages have no parent navigation. Printed Books show the linked Genizah title inside the **Holdings and access** grid. Its full metadata stays on the Genizah's own page. Incoming links use public records, with an API lookup fallback when Omeka's `subjectValues()` is empty.

Always record Work relationships on the **Work**, using `yido:manuscripts` or `yido:printedEditions`. Both **Transmission** and the witness's **Work: …** navigation use those same relationships. A `yido:content` link pointing back to a Work is a metadata error to correct in Omeka; the theme does not infer a Work relationship from it.

Manuscript names appear under **Titles and Content**. Content values appear in a separate **Contents** section: linked texts open their full record, literal values remain plain text, and annotations such as page ranges are shown beside the entry. Incoming `yido:isPartOf` records also appear here, deduplicated by item ID against existing content links. Both Single Work classes use the shared metadata sections. Parent links appear in the heading; unusual or annotated `yido:isPartOf` values remain in **Further information**. Incoming `yido:reprintOf` records appear as **Reprints** under **Notes and bibliography**.

The generic **Linked resources** block is hidden for Work, Manuscript, Printed Book, and both Single Work classes. Other classes and item sets keep Omeka's normal block. When adding a new incoming relationship for these five classes, add it to their custom view too: incoming links do not use the **Further information** fallback. The site setting to exclude incoming resources outside the current site is respected.

Yiddish titles appear directly below the main item title, with right-to-left text direction. Work pages use `yido:workTitleHebrew`; Manuscripts, Printed Books, and their Single Works use `yido:shortTitleYiddish`. Empty titles are omitted; alternative Yiddish titles stay in **Titles and Content**.

All item classes show collection memberships under **Further information** at the end of their metadata. The section appears when either additional metadata or a meaningful collection membership exists. Technical sets matching the item's class, and the Works / Printed Books browse sets used by the class badge, are omitted. Collection titles respect locale filtering and the site setting to exclude resources outside the site. Removing the Item sets block from the resource-page configuration hides memberships; if Values is removed instead, Omeka's standalone Item sets block remains available. Genizah and other contextual relationships keep their existing placement.

## Metadata browse links

`MetadataBrowseValue` is shared by the Work preview and full witness renderers.
Its `BROWSE_PROPERTIES` allowlist covers holdings institutions/places, publication
places, creation places, printers/publishers (`yido:publisher`), creators
(`dcterms:creator` and `yido:creator`), authors (`yido:author`), compilers
(`yido:compiler`), editors (`yido:redactor`), and their Yiddish fields
(`yido:publisherYiddish`, `yido:creatorYiddish`, `yido:authorYiddish`,
`yido:compilerYiddish`, `yido:redactorYiddish`). This covers every non-date field
in **Creation and publication**. Each link uses native property search within
the current site: `res` for a linked resource ID, otherwise `eq`
for the authority URI or literal text. Searches stay within the clicked
property; no cross-role or spelling normalization is inferred. HTTP(S)
authority records remain accessible through a separate arrow.

Adding a supported property requires an explicit allowlist entry. Returning
`null` delegates other values to the existing renderer; the calling templates
continue to handle language, direction, and annotations. Shelfmarks retain the
institution context and special handling documented below. Names and their
Yiddish variants search their own property; they are not merged across roles or
languages. Creation/publication dates, including Jewish dates, retain their
normal display. Other sections remain limited to the explicit allowlist. This
feature requires no backend or deployment changes.

Native exact search trims query text, so literal names with leading whitespace
or trailing newlines can fail to match their own record. The theme preserves
saved metadata. Checks on 2026-12-10 found this in item 7's `creatorYiddish`,
`author`, and `authorYiddish`, item 176's `creatorYiddish`, item 12's `redactor`,
and item 163's `publisherYiddish`; these require editorial cleanup rather than
a different query operator.

Item browse uses `common/metadata-search-filters` only to give supported
fields role-specific names for positive exact/resource filters, preserving
AND/OR prefixes. It passes a `filterLabels` map keyed by Omeka's native filter
labels to `common/search-filters`. Other properties and operators keep their
native names. The shared template from master resolves readable values for
all properties and renders the compact context; do not duplicate that logic
here. Its public-metadata scope, fallback behavior, and query preservation
remain unchanged. See the [configuration guide](docs/configuration.md#search-context-and-filter-removal) for details.

## Feature browse links

The helper links only `boolean` values for catchwords, illustrations, initials /
capital letters, glosses, marginalia, and rubrications. It keeps the existing
checkmark/cross and adds a translated accessible search description. Descriptive
Marginalia and Special features remain text; other boolean properties retain
their existing renderer.

DataTypeRdf stores booleans as `1` / `0`, but Omeka ignores an exact `0` query.
Each feature link therefore combines **has data type boolean** with **is exactly
1** (Yes) or **is not exactly 1** (No). Missing metadata and descriptive notes do
not count as No. The metadata search-filter wrapper recognizes this two-row
query and renders one Yes/No filter. Its × removes both conditions through
`SearchFilterRemoveLinks`' optional property groups, preserving other filters
and restarting pagination. Extended or edited property queries keep their
explicit native conditions; queries themselves are never rewritten.

## Shelfmark search decision 2026-12-10

The agreed first step is a theme-only implementation using Omeka's native
property search: **Shelfmark is exactly** AND **Institution is exactly** (or the
institution's linked resource ID). The implementation and all deployment scope
stay in the theme; no custom module or Docker integration is required.

Each complete saved shelfmark field gets one link. Newline-separated values
remain displayed on separate lines but are searched together as one field.
Native visibility, sorting, pagination and search-filter labels apply. A unique
field can return only its own entry, subject to native comparison semantics.

### Accepted native-search limits

- Whole fields are compared, not individual shelfmark lines. Different grouping
  or ordering of multiline values can prevent a match.
- Omeka trims search input. A trailing newline saved in the data can therefore
  prevent the source record itself from matching. The known Munich example
  below needs editorial cleanup; the theme does not modify saved metadata.
- Database collation determines case and whitespace comparison. The theme does
  not add normalization or guarantee byte-exact comparison.
- The institution and shelfmark conditions apply independently to the result
  item. They cannot enforce that both belong to the same holdings row.
- Links are emitted only where the source institution can be assigned clearly:
  via the existing holdings table or a sole institution in the list fallback.

A custom backend module was initially implemented for line-level matching and
same-row validation. It exceeded the agreed scope and was removed. The project
owner explicitly chose native search with the above limitations. Do not
reintroduce backend or deployment changes without a separate scope agreement.

### Data audit

The local API and database contained 60 items, all public. Of these, 35 had
57 saved shelfmark values. After trimming line-end whitespace, 55 distinct
shelfmarks remained. Only two groups were shared between items:

| Institution | Shelfmark | Item IDs |
| --- | --- | --- |
| Bodleian Library | `MS. Opp. add. 4° 136` | 76, 78 |
| Bayerische Staatsbibliothek | `Res/4 L.as. 222` | 8, 9 |

One Munich value has a trailing newline; a raw whole-field equality search would
miss that pair. Both groups consist of a manuscript/printed-book record and a
record classified as a contained single work. Four of the 35 items with
shelfmarks (about 11%) share a full shelfmark after trimming, although native
whole-field search can miss the uncleaned Munich value.

The sample `Opp. 8° 1103` currently appears only as `(19)` on item 154.
Likewise, `Opp. 8° 556` appears only as `(11)` on item 155 and `Opp. 8° 1114`
only as `(2)` on item 162. Removing final numeric parenthetical suffixes as an
exploratory check yielded no additional shared groups. This does not establish
physical volume membership.

### Deferred question: shared physical volumes

The original request also covers finding different pieces of the same volume,
for example `(19)` and `(20)` under `Opp. 8° 1103`. Exact shelfmark matching does
not provide this relationship. A future step should explicitly record a common
volume identifier together with the institution; value annotations were discussed
as one option, without requiring a separately titled parent item.

Do not infer volumes by removing arbitrary parentheses: current values also
contain extent notes such as `(3 fols.)`. Different institution authority IDs
also remain distinct until editorially reconciled. A future structured solution
should enforce institution/shelfmark pairing within a holdings row, rather than
their independent presence in the same item. Editorial policy and the scope of volume-level linking remain
pending the project team's clarification. No volume field or inferred grouping
was added in this first step.
