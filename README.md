# Omeka S theme for MAObjects

**MAObjects S** is a configurable theme for research collections and online
exhibitions, with branding drawn from the [University of Mannheim](https://www.uni-mannheim.de/). It is developed
by [Mannheim University Library](https://www.bib.uni-mannheim.de/) for its
MAObjects service, where researchers publish digital objects, describe them with
structured metadata, and share their collections through Omeka.

The theme is based on [Center Row for Omeka S](https://github.com/omeka-s-themes/centerrow)
and follows the design conventions of
[MAObjects for Omeka Classic](https://github.com/UB-Mannheim/theme-maobjects).

## Features

- **Flexible branding:** configurable logos, subtitle, banner, footer columns,
  legal links, and social icons.
- **Responsive navigation:** mobile menu, dropdowns, search toggle, keyboard
  navigation, and visible focus indicators.
- **Collection browsing:** grid/list layouts, shared result cards, optional
  resource-class labels, and compact pagination.
- **Search:** readable filter values, individual × removal links, and a
  responsive advanced-search form.
- **Research metadata:** locale-aware output, Greek/Hebrew/Yiddish font support,
  Boolean display options, and native metadata-format links.

## Installation

1. Place the theme in your Omeka S installation's `themes/maobjects-s` directory.
2. Open your site's **Theme** screen and select **MAObjects S**.
3. Open **Edit theme settings** to configure branding and presentation.

- Supports **Omeka S 4.x**, as declared in [config/theme.ini](config/theme.ini).
- Compiled stylesheets are included; Node.js is needed only for Sass development.
- See the [Omeka S theme manual](https://omeka.org/s/docs/user-manual/sites/site_theme/)
  for installation details.

## Configuration

Open **Site → Theme → Edit theme settings**. Settings apply to each site separately.

- **Header and banner:** logos, subtitle position, search mode, navigation depth,
  banner visibility, dimensions, and alternative text.
- **Footer:** institutional logos, up to three link columns, additional HTML,
  legal links, social icons, and an optional gradient.
- **Browse and resource pages:** fixed or switchable grid/list layouts,
  resource-class labels, metadata output links, and Boolean display.
- **Resource-page blocks:** arrange values, media, and other blocks in Omeka's
  native resource-page configuration.

See the [configuration guide](docs/configuration.md) for field behavior,
footer-link examples, search details, and font configuration.
Onheyb-specific metadata and editorial decisions are documented in [DEV.md](DEV.md).

## Development

Install dependencies and build CSS from the theme directory:

```sh
npm ci
node node_modules/gulp/bin/gulp.js css
```

- Edit Mannheim styling in `asset/sass/_maobjects.scss`; include the generated CSS.
- Use `node node_modules/gulp/bin/gulp.js css:watch` while working on Sass.
- Keep upstream Center Row partials and bundled third-party assets intact.
- See [AGENTS.md](AGENTS.md) for repository structure and validation guidance.

## Copyright and licence

**MAObjects adaptations:** Copyright © 2024–present [Mannheim University Library](https://www.bib.uni-mannheim.de/), Mannheim, Germany https://www.bib.uni-mannheim.de/

Center Row is Copyright © 2016-present Corporation for Digital Scholarship, Vienna, Virginia, USA http://digitalscholar.org

The Corporation for Digital Scholarship distributes the Omeka source code under the GNU General Public License, version 3 (GPLv3). The full text of this license is given in the license file.

The Omeka name is a registered trademark of the Corporation for Digital Scholarship.

Third-party copyright in this distribution is noted where applicable, including the
  [DejaVu font licence](asset/fonts/DejaVu-LICENSE.txt) and
  [social-icon credits](asset/img/footer/social/README.md).

All rights not expressly granted are reserved.