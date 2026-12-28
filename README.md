# Clesk WP Child Theme: starting point for a client website

A ready-to-use child theme for the [Clesk WP Theme](https://github.com/troesner-clesk/clesk-wp-theme). The parent theme brings the page builder and 23 components, this child theme gives them the look of the client: colors, fonts, spacing and corners in plain CSS, no build step.

| Parent theme as delivered | With fourteen lines in `custom.css` |
|---|---|
| ![The demo page in the default look](https://raw.githubusercontent.com/troesner-clesk/clesk-wp-theme/main/screenshot.png) | ![The same page with other colors, another heading font and smaller corners](screenshot.png) |

## Requirements

- WordPress 6.2 or newer, PHP 8.0 or newer
- [Clesk WP Theme](https://github.com/troesner-clesk/clesk-wp-theme) as parent theme
- [SCF (Secure Custom Fields)](https://wordpress.org/plugins/secure-custom-fields/), a free plugin

## Quick start

1. Install the parent theme: download **[clesk-wp-theme.zip](https://github.com/troesner-clesk/clesk-wp-theme/releases/latest/download/clesk-wp-theme.zip)** and upload it under **Appearance > Themes > Add Theme > Upload Theme**.
2. Download **[clesk-wp-theme-child.zip](https://github.com/troesner-clesk/clesk-wp-theme-child/releases/latest/download/clesk-wp-theme-child.zip)** and upload it the same way.
3. Activate the child theme under **Appearance > Themes**.
4. Edit `custom.css` and save. That's it.

> **Important:** Use the download links above. The ZIP file behind GitHub's green "Code" button creates other folder names, and WordPress then does not find the parent theme.

For a client project, rename the folder, change `Theme Name` in `style.css` and replace `screenshot.png`. Leave the line `Template: clesk-wp-theme` as it is.

## Design tokens

Open `custom.css`, remove the comment signs around a value and change it. Everything else keeps the default of the parent theme:

```css
:root {
    --color-primary: #e11d48;        /* rose */
    --color-primary-hover: #be123c;
    --font-heading: 'Playfair Display', serif;
    --radius-lg: 0;                  /* sharp corners */
}
```

| Token | Default | Purpose |
|---|---|---|
| `--color-primary` | `#3b82f6` | Buttons, links, active states |
| `--color-primary-hover` | `#2563eb` | The same elements under the mouse pointer |
| `--color-primary-light` | `#dbeafe` | Icon backgrounds, highlights |
| `--color-secondary` | `#10b981` | Badge of the highlighted price plan |
| `--color-heading` | `#111827` | All headings (h1 to h6) |
| `--color-text` | `#374151` | Body text |
| `--color-background` | `#ffffff` | Page background |
| `--color-surface` | `#f9fafb` | Section and card backgrounds |
| `--color-border` | `#e5e7eb` | Borders, dividers |
| `--font-heading` | `'Inter', system-ui` | Heading font |
| `--font-body` | `'Inter', system-ui` | Body font |
| `--radius-sm`, `-md`, `-lg`, `-xl` | `0.25rem` to `1rem` | Corners |
| `--shadow-sm`, `-md`, `-lg`, `-xl` | various | Shadows |
| `--section-padding-y` | `4rem` | Vertical section padding |

`custom.css` contains every token that the components use, with a short description. Longer explanations are in the [wiki](https://github.com/troesner-clesk/clesk-wp-theme/wiki/Design-Tokens).

## Your own fonts

Put the font files into the child theme and load them in `custom.css`:

```css
@font-face {
    font-family: 'Playfair Display';
    src: url('fonts/playfair-display.woff2') format('woff2');
    font-weight: 400 900;
    font-display: swap;
}

:root {
    --font-heading: 'Playfair Display', serif;
}
```

Fonts on your own server load faster, and your visitors do not have to contact Google. For websites in the EU this avoids a common GDPR problem.

## Changing the HTML of a component

Copy the template from the parent theme into your `components/` folder and edit the copy. WordPress then uses the copy:

```bash
mkdir -p components/hero
cp ../clesk-wp-theme/components/hero/hero.php components/hero/hero.php
```

Compare your copy with the original after an update of the parent theme. A copy does not receive its improvements.

## Fewer components for editors

All 23 components are available from the start. Switch off what the project does not need under **Clesk WP Theme > Components**. `functions.php` shows how to preselect them for a new website.

## Files

```
clesk-wp-theme-child/
├── style.css        Name of the theme and of its parent
├── custom.css       Design tokens and your own CSS
├── functions.php    Loads custom.css, place for your own functions
├── screenshot.png   Preview image under Appearance > Themes
└── components/      Copies of component templates, empty at first
```

`./scripts/build-zip.sh` packs the theme as `build/clesk-wp-theme-child.zip`.

## License

GPL-2.0-or-later, see [LICENSE](LICENSE).

## Credits

Built by [Clesk Digital GmbH](https://clesk.de), written by [Tobias Rösner](https://github.com/troesner-clesk).
