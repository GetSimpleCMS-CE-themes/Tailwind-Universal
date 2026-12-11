# TW Universal

A universal, responsive theme for **GetSimple CMS CE**, built on **Tailwind CSS 3.4**.
Four carousel variants, ten editable page sections, five navigation styles and three home page layouts.
The compiled Tailwind file ships inside the theme, so the site works offline with no build step and no CDN.

Placeholder photos come from [Pexels](https://www.pexels.com/) and are free to use. Replace them with your own in `images/`.

## Highlights

- **Light and dark mode**: header switch, the choice is remembered, no flash while loading.
- **Four carousels**: slide, crossfade, cards row and thumbnails. Autoplay, arrows, dots, swipe and keyboard support.
- **Ten section types**: hero, carousel, features, steps, gallery, stats, testimonials, logos, FAQ and a closing call to action.
- **Sections are a list**: reorder them, switch them off, or change the copy in `config.inc.php`.
- **Five navigation styles**: classic, centred, split, minimal (drawer) and a floating pill bar.
- **Three home pages**: universal sections, carousel showcase, portfolio grid.
- **Five page templates**: sidebar right, sidebar left, centred reading, full width and contact.
- **Gallery lightbox** with keyboard escape, no extra library.
- **Accessible**: skip link, visible focus, ARIA carousel, keyboard support, reduced motion support.
- **SimplePress ready**: 40 options in the plugin's theme settings and live customizer.

## Installation

1. Copy the theme folder (downloaded here as `Tailwind-Universal`) into the `theme/` directory.
2. In the admin open **Themes** and activate **TW Universal**.
3. Open `theme/Tailwind-Universal/config.inc.php` and change the colours, copy and contact details.
4. Create pages and pick a template in the **Template** field of each page.

You can also download the ZIP and extract it directly inside `theme/`. The folder name can be anything, as long as it stays consistent.

Requirements: GetSimple CMS CE 3.3+, PHP 7.4 or newer. Tested on PHP 8.5.

## Page templates

| Template | Use it for |
| --- | --- |
| `template.php` | default: content plus a sidebar on the right |
| `page-sidebar-left.php` | content with the sidebar on the left |
| `page-centered.php` | narrow column for reading |
| `page-fullwidth.php` | full width: galleries, tables, maps |
| `contact.php` | contact cards, content, optional map |
| `home.php` | home page: all enabled sections, in config order |
| `home-showcase.php` | home page: full height carousel first, then highlights |
| `home-portfolio.php` | home page: short intro, two column work grid, quotes |

Set the home page in GetSimple as the page with the `index` slug and assign one of the `home-*.php` templates.

## Sections

`sections` in `config.inc.php` is an ordered list. Each entry has a `type` and `enabled` flag:

```php
'sections' => [
    ['type' => 'hero', 'enabled' => true, 'variant' => 'split', /* … */],
    ['type' => 'carousel', 'enabled' => true, 'variant' => 'thumbs', /* … */],
    ['type' => 'gallery', 'enabled' => false, /* … */],
    // …
],
```

Available types and their main options:

| Type | Options |
| --- | --- |
| `hero` | `variant` (`split`, `centered`, `image`), `eyebrow`, `heading`, `lead`, `image`, `buttons` |
| `carousel` | `variant` (`slide`, `fade`, `cards`, `thumbs`), `title`, `lead`, `autoplay`, `interval`, `arrows`, `dots`, `height`, `slides` |
| `features` | `title`, `lead`, `items` (`icon`, `title`, `text`) |
| `steps` | `title`, `lead`, `items` (`title`, `text`) |
| `gallery` | `title`, `lead`, `columns` (`2`, `3`, `4`), `items` (`image`, `title`, `text`) |
| `stats` | `title`, `items` (`value`, `suffix`, `label`) |
| `testimonials` | `title`, `lead`, `items` (`quote`, `name`, `role`) |
| `logos` | `title`, `items` (names) |
| `faq` | `title`, `lead`, `items` (`q`, `a`) |
| `cta` | `title`, `text`, `label`, `url` |

Icons for `features`: `layers`, `bolt`, `shield`, `star`, `users`, `check`, `grid`, `sparkles`, `chart`, `globe`, `heart`, `clock`.

## Carousels

One block renders all four variants:

| Variant | Behaviour |
| --- | --- |
| `slide` | one slide at a time, horizontal slide |
| `fade` | crossfade between slides |
| `cards` | horizontally scrollable cards, one to three per view |
| `thumbs` | large slide with a thumbnail strip |

Autoplay stops on hover and focus, respects `prefers-reduced-motion`, supports arrow keys and swipe.
Slides take `image`, `eyebrow`, `title`, `text`, `label` and `url` (empty URL points to the contact page).

## Navigation

```php
'nav_style' => 'floating', // classic | centered | split | minimal | floating
'nav_sticky' => true,
'nav_cta' => ['label' => 'Start a project', 'url' => '', 'enabled' => true],
```

Menu entries come from pages with **Add to menu** checked. Order follows **Page order** in the page manager,
nesting follows the **Parent** field. Private pages are hidden from visitors.

## SimplePress integration

With the [SimplePress](https://github.com/GetSimpleCMS-CE-plugins/plugin-SimplePress) plugin active,
40 theme options appear in **SimplePress → Theme** and in its visual customizer. The theme works the same without the plugin.

- Saved values win over `config.inc.php`; untouched options keep the file value.
- The theme calls the standard `theme-header` and `theme-footer` hooks, so plugin custom CSS and the front-end admin bar work.
- Section switches, carousel variant, autoplay and interval are editable from the admin.
- Logo and hero images accept a media library file or a theme path such as `images/logo.svg`.

Editable sections: Appearance, Navigation, Brand, Home page, Home sections (on/off per block), Footer and contact.

Still file-only on purpose: slide contents, gallery images, list items (features, steps, testimonials, FAQ) and the `strings` array.

## Colours and fonts

| Option | Default | Meaning |
| --- | --- | --- |
| `color_mode` | `auto` | `auto`, `light` or `dark` |
| `accent` | `#4f46e5` | main colour in light mode |
| `accent_dark` | `#a5b4fc` | main colour in dark mode |
| `accent2` | `#ec4899` | second colour for gradients |
| `container` | `default` | `default`, `wide` or `narrow` |
| `radius` | `2xl` | `none`, `md`, `lg`, `xl`, `2xl`, `3xl` |
| `font` | `sans` | `sans`, `serif` or `mono` (system fonts only) |

The theme sets `--accent`, `--accent-dark`, `--accent2` and `--radius` from the config, so colours can be changed without rebuilding CSS.

## Editing the styles

`vendor/tailwind.css` is compiled and minified. To change markup classes, rebuild it:

```bash
npm install -D tailwindcss@3.4.17
npx tailwindcss -c tailwind.config.js -i css/src.css -o vendor/tailwind.css --minify
```

`tailwind.config.js` scans `*.php`, `parts/*.php` and `js/*.js`. The source lives in `css/src.css`.

## File structure

```
Tailwind-Universal/
├── config.inc.php      theme settings and sections
├── functions.php       helpers (tw_ prefix) and SimplePress registration
├── header.inc.php      header, navigation, drawer
├── footer.inc.php      footer, scripts
├── template.php        default page
├── page-*.php          page templates
├── home-*.php          home page templates
├── contact.php         contact page
├── parts/              hero, carousel, sections, article, sidebar
├── css/src.css         Tailwind source
├── js/theme.js         carousel, drawer, mode switch, lightbox
├── images/             Pexels placeholders and the theme screenshot
├── vendor/tailwind.css compiled CSS
└── tailwind.config.js  build config
```

## Photos

The demo photos are from Pexels and free to use under the [Pexels license](https://www.pexels.com/license/).
They are included so the theme looks complete out of the box; replace them in `images/` with your own.

## Security and quality

- Every configuration string is escaped (`htmlspecialchars`).
- No external requests: local CSS, local images, system fonts.
- No jQuery and no tracking scripts. The theme does not modify GetSimple core files.
- Tested in Chromium and Firefox between 360 and 1440 px wide, light and dark.

## Preview images

`images/screenshot.png` is a 1280×840 capture of the demo home page.
`images/thumb.png` is the 704×576 catalogue thumbnail (11:9): the whole
screenshot scaled to 704 px wide, with the remaining height filled with the page
background, so nothing is cropped or stretched. It stays sharp on high-density
screens when a theme directory shows it around 350 px wide.

## Changelog

**1.0.0**

- First public release: Tailwind CSS build, four carousels, ten sections, five navigations, three home pages, five page templates.
- SimplePress integration with 40 settings.

## License

Theme code: MIT. Tailwind CSS: MIT. Photos: Pexels license.
