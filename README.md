# Native Material

A Drupal module that serves **Google Material Symbols Outlined** and the classic **Material Icons** families from your own web server.

## Features

- **Self-hosted:** no requests to `fonts.googleapis.com` or `fonts.gstatic.com`, so visitor data is not sent to Google to load icons.
- **Load on demand:** nothing is added to a page unless a library is attached.
- **`font-display: block`:** hides ligature names (`settings`, `home`) while the font loads. After the browser's block period (about 3 s) the name can still show as text.
- **Libraries:**
  - `native_material/symbols`: Material Symbols Outlined variable font (about 4 MB).
  - `native_material/icons`: Material Icons Regular, Outlined, Round, Sharp and Two Tone.
  - `native_material/all`: both.

## Requirements

- Drupal 11 or 12. For Drupal 10, use release 1.x.

## Installation

Add the repository to your project, then require the package:

```bash
composer config repositories.native_material vcs https://github.com/Javier-Macia/native_material
composer require javierms/native_material
drush en native_material -y
```

### Upgrading from 1.x

2.0.0 no longer preloads the Symbols font on every page. Run `drush cr` after updating.

To keep preloading, add this to your theme, only where the icons are used:

```php
$page['#attached']['html_head'][] = [
  [
    '#tag' => 'link',
    '#attributes' => [
      'rel' => 'preload',
      'href' => base_path() . \Drupal::service('extension.list.module')->getPath('native_material') . '/fonts/MaterialSymbolsOutlined.woff2',
      'as' => 'font',
      'type' => 'font/woff2',
      'crossorigin' => 'anonymous',
    ],
  ],
  'preload_material_symbols_woff2',
];
```

## Usage

In your theme or module `*.libraries.yml`:

```yaml
my_library:
  dependencies:
    - native_material/symbols
```

Or in Twig:

```twig
{{ attach_library('native_material/symbols') }}
```

Icons are drawn from text ligatures. Add `translate="no"` so automatic translation does not break them.

```html
<!-- Decorative icon: hidden from screen readers. -->
<span class="material-symbols-outlined" aria-hidden="true" translate="no">settings</span>

<!-- Icon-only control: the control carries the label. -->
<button type="button" aria-label="Home">
  <span class="material-icons" aria-hidden="true" translate="no">home</span>
</button>
```

## Font files

Source: [google/material-design-icons](https://github.com/google/material-design-icons) and Google Fonts. The upstream release of the bundled files is not recorded; `MaterialSymbolsOutlined.woff2` differs from the one currently in that repository. SHA-256 of the bundled files:

```text
8265f64786397d6b832d1ca0aafdf149ad84e72759fffa9f7272e91a0fb015d1  MaterialIcons-Regular.woff2
35dca8a7145a17c8d1306f25a3ca091578e15396f0b22d61eb8e73262ac75577  MaterialIconsOutlined-Regular.woff2
c948f1263341699b3c1e9c55d8d0f3e446669d0f2b9d55494c6169222c0243a6  MaterialIconsRound-Regular.woff2
d31bfb81d56e790e0d9e2fa00b83df8f7159f9063114cdc014859b1d483956c8  MaterialIconsSharp-Regular.woff2
1e673ba8589654794d2ad375c2873f1870a4578f2b3e847dcc407add03b57ac2  MaterialIconsTwoTone-Regular.woff2
c5c96fcb27145d17a04cb2fa68d33921ca4258c6bb2cf6fac8b1bce401595e57  MaterialSymbolsOutlined.woff2
```

Update this list whenever a font is replaced.

## Tests

```bash
scripts/test.sh '^11' /tmp/native_material_site
```

## License

- Module code: GNU General Public License v2.0 or later (GPL-2.0-or-later).
- Font assets: Apache License 2.0 (Google LLC).
