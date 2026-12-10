<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
/**
 * TW UNIVERSAL THEME SETTINGS - GetSimple CMS CE
 *
 * Everything you normally change lives in this file: colours, navigation,
 * home page sections, images, contact details and interface labels. Every
 * option is optional, the default from this file is used when you leave
 * something out.
 *
 * With the SimplePress plugin active, the most common options can also be
 * changed in SimplePress -> Theme and in its visual customizer. Saved values
 * win over this file; everything else keeps the value written here.
 *
 * Placeholder photos come from Pexels (free to use, no attribution needed).
 * Replace them with your own images in the images/ folder.
 */

return [

    /* ---------------------------------------------------------------
     * COLOURS AND LAYOUT
     * --------------------------------------------------------------- */

    // 'auto' follows the system, visitors can switch with the header button.
    'color_mode' => 'auto',

    // Main colour: buttons, links, highlights.
    'accent' => '#4f46e5',

    // Main colour in dark mode (usually lighter).
    'accent_dark' => '#a5b4fc',

    // Second colour for gradients and small accents.
    'accent2' => '#ec4899',

    // Content width: 'default' (1152px), 'wide' (1400px), 'narrow' (896px).
    'container' => 'default',

    // Corner rounding: 'none', 'md', 'lg', 'xl', '2xl', '3xl'.
    'radius' => '2xl',

    // Font stack: 'sans' (system), 'serif' or 'mono'. No external fonts.
    'font' => 'sans',

    /* ---------------------------------------------------------------
     * NAVIGATION
     * --------------------------------------------------------------- */

    // 'classic' | 'centered' | 'split' | 'minimal' | 'floating'
    //   classic  - logo left, menu right
    //   centered - logo centred, menu on a second row
    //   split    - menu split into two halves around the logo
    //   minimal  - logo and a menu button only (side drawer)
    //   floating - detached rounded bar that floats over the page
    'nav_style' => 'floating',

    // Keep the header visible while scrolling.
    'nav_sticky' => true,

    // Button in the header. Empty 'url' points to the contact page.
    'nav_cta' => ['label' => 'Start a project', 'url' => '', 'enabled' => true],

    /* ---------------------------------------------------------------
     * BRAND
     * --------------------------------------------------------------- */

    // Logo text. Empty uses the site name from GetSimple.
    'logo_text' => '',

    // Logo image, e.g. 'images/logo.svg' or a media library URL.
    'logo_image' => '',

    // Small line under the name. Empty hides it.
    'tagline' => '',

    /* ---------------------------------------------------------------
     * HOME PAGE SECTIONS
     *
     * The order in this array is the order on the page. Set
     * 'enabled' => false to hide a section without deleting it.
     *
     * Types: hero, carousel, features, steps, gallery, stats,
     *        testimonials, logos, faq, cta
     * --------------------------------------------------------------- */

    'sections' => [

        [
            'type' => 'hero',
            'enabled' => true,
            'variant' => 'split',        // split | centered | image
            'eyebrow' => 'Independent studio',
            'heading' => '',            // empty = page title
            'lead' => 'We design and build calm, fast websites that stay out of the way. Content first, no noise, no clutter.',
            'image' => 'images/slide-1.jpg',
            'buttons' => [
                ['label' => 'See our work', 'url' => '#work', 'style' => 'accent'],
                ['label' => 'Get in touch', 'url' => '', 'style' => 'outline'],
            ],
        ],

        [
            'type' => 'carousel',
            'enabled' => true,
            'variant' => 'slide',       // slide | fade | cards | thumbs
            'title' => 'What we are working on',
            'lead' => 'Four ways to show the same story: a classic slider, a crossfade, a row of cards or a gallery with thumbnails.',
            'autoplay' => true,
            'interval' => 6000,
            'arrows' => true,
            'dots' => true,
            'height' => 'lg',           // md | lg | screen
            'slides' => [
                [
                    'image' => 'images/slide-1.jpg',
                    'eyebrow' => 'Strategy',
                    'title' => 'Start with the story, not the template',
                    'text' => 'Short discovery, clear priorities and a content plan you can actually keep.',
                    'label' => 'How we work',
                    'url' => '',
                ],
                [
                    'image' => 'images/slide-2.jpg',
                    'eyebrow' => 'Design',
                    'title' => 'A design system that survives real content',
                    'text' => 'Type, colour and spacing decided once, then reused across every page.',
                    'label' => 'See the process',
                    'url' => '',
                ],
                [
                    'image' => 'images/slide-3.jpg',
                    'eyebrow' => 'Build',
                    'title' => 'Fast pages, small files, no surprises',
                    'text' => 'Tailwind CSS compiled into one local stylesheet. No CDN, no tracking, no jQuery.',
                    'label' => 'Read more',
                    'url' => '',
                ],
            ],
        ],

        [
            'type' => 'features',
            'enabled' => true,
            'title' => 'Built to be edited',
            'lead' => 'Everything you see on the home page is a block in config.inc.php. Turn one off, reorder them, change the copy.',
            'items' => [
                ['icon' => 'layers', 'title' => 'Section blocks', 'text' => 'Hero, carousel, features, steps, gallery, stats, testimonials, logos, FAQ and a closing call to action.'],
                ['icon' => 'sparkles', 'title' => 'Four carousels', 'text' => 'Slide, fade, cards and thumbnails. Autoplay, arrows and dots are single settings.'],
                ['icon' => 'bolt', 'title' => 'No build step needed', 'text' => 'The compiled Tailwind file ships inside the theme, so the site works offline and loads fast.'],
            ],
        ],

        [
            'type' => 'steps',
            'enabled' => true,
            'title' => 'A small, predictable process',
            'lead' => 'Three steps, no long workshops, no 60-page decks.',
            'items' => [
                ['title' => 'Talk', 'text' => 'One call about the goal, the audience and what the site has to do.'],
                ['title' => 'Shape', 'text' => 'A short page plan with real copy, so design starts from content.'],
                ['title' => 'Ship', 'text' => 'Build, test on phones and desktop, hand over with a short guide.'],
            ],
        ],

        [
            'type' => 'gallery',
            'enabled' => true,
            'title' => 'Recent work',
            'lead' => 'A simple grid: replace the images and captions in the config file.',
            'columns' => 3,             // 2 | 3 | 4
            'items' => [
                ['image' => 'images/slide-2.jpg', 'title' => 'Northwind Consulting', 'text' => 'Six pages, one clear message.'],
                ['image' => 'images/slide-3.jpg', 'title' => 'Atlas Studio', 'text' => 'Portfolio with a gallery carousel.'],
                ['image' => 'images/slide-4.jpg', 'title' => 'Signal Labs', 'text' => 'Product site, dark mode first.'],
                ['image' => 'images/slide-5.jpg', 'title' => 'Kern & Co', 'text' => 'Editorial layout and a small blog.'],
                ['image' => 'images/slide-6.jpg', 'title' => 'Field Notes', 'text' => 'Documentation that people read.'],
                ['image' => 'images/slide-7.jpg', 'title' => 'Bright Metric', 'text' => 'Reports, charts and a clean contact page.'],
            ],
        ],

        [
            'type' => 'stats',
            'enabled' => true,
            'title' => '',
            'items' => [
                ['value' => '48', 'suffix' => 'h', 'label' => 'From brief to a clickable draft'],
                ['value' => '100', 'suffix' => '%', 'label' => 'Local assets, no external requests'],
                ['value' => '7', 'suffix' => '', 'label' => 'Pexels placeholders included'],
            ],
        ],

        [
            'type' => 'testimonials',
            'enabled' => true,
            'title' => 'Kind words',
            'lead' => 'Three short quotes, editable in the config file.',
            'items' => [
                ['quote' => 'The new site is quick to edit and finally looks right on a phone. We stopped needing a developer for small text changes.', 'name' => 'Anna Kowalska', 'role' => 'Founder, Atlas Studio'],
                ['quote' => 'Clear process, honest timeline, no surprises on the invoice.', 'name' => 'Marek Nowak', 'role' => 'Marketing, Kern & Co'],
                ['quote' => 'Dark mode by default and still readable in daylight. Small details done right.', 'name' => 'Julia Zielinska', 'role' => 'Product, Signal Labs'],
            ],
        ],

        [
            'type' => 'logos',
            'enabled' => true,
            'title' => 'Trusted by small teams',
            'items' => ['Northwind', 'Atlas', 'Signal', 'Kern & Co', 'Field Notes'],
        ],

        [
            'type' => 'faq',
            'enabled' => true,
            'title' => 'Questions, answered',
            'lead' => 'The accordion works without JavaScript and keeps its state in the URL hash.',
            'items' => [
                ['q' => 'Does this theme need a build step?', 'a' => 'No. The compiled Tailwind CSS is inside the theme. If you change PHP classes later, rebuild with the included source file.'],
                ['q' => 'Can I use my own photos?', 'a' => 'Yes. Drop them into images/ and change the paths in config.inc.php, or pick files from the SimplePress media library.'],
                ['q' => 'Is SimplePress required?', 'a' => 'No. The theme works from config.inc.php alone. With SimplePress active, the main options also appear in its customizer.'],
                ['q' => 'How many languages?', 'a' => 'The theme ships in English. Translate the labels in the strings array at the bottom of this file.'],
            ],
        ],

        [
            'type' => 'cta',
            'enabled' => true,
            'title' => 'Have a project in mind?',
            'text' => 'Tell us what you need in a short message. We answer within one working day.',
            'label' => 'Start the conversation',
            'url' => '',
        ],

    ],

    /* ---------------------------------------------------------------
     * FOOTER AND EXTRAS
     * --------------------------------------------------------------- */

    'footer_note' => 'A small studio for websites that are easy to read, easy to edit and quick to load.',
    'contact' => [
        'email' => '',
        'phone' => '',
        'address' => '',
        'hours' => '',
        'map_url' => '',
    ],
    'back_to_top' => true,
    'breadcrumbs' => true,
    'credits' => true,
    'copyright' => '',

    /* ---------------------------------------------------------------
     * INTERFACE STRINGS
     * --------------------------------------------------------------- */

    'strings' => [
        'skip'          => 'Skip to content',
        'menu'          => 'Menu',
        'open_menu'     => 'Open menu',
        'close'         => 'Close',
        'expand'        => 'Expand submenu',
        'home'          => 'Home',
        'light'         => 'Switch to light mode',
        'dark'          => 'Switch to dark mode',
        'back_to_top'   => 'Back to top',
        'read_more'     => 'Read more',
        'previous'      => 'Previous slide',
        'next'          => 'Next slide',
        'slides'        => 'Slides',
        'slide'         => 'Slide',
        'pages'         => 'Explore more',
        'contact'       => 'Contact',
        'contact_title' => 'Let us talk',
        'contact_text'  => 'A short message is enough. Tell us what the site should do.',
        'email'         => 'Email',
        'phone'         => 'Phone',
        'address'       => 'Address',
        'hours'         => 'Hours',
        'email_us'      => 'Send a message',
        'call_us'       => 'Call us',
        'updated'       => 'Updated',
        'empty'         => 'This page has no content yet. Add it in the GetSimple admin.',
        'breadcrumb'    => 'Breadcrumb',
        'navigation'    => 'Primary menu',
        'sidebar'       => 'More pages',
        'gallery'       => 'Gallery',
        'close_image'   => 'Close image',
        'map'           => 'Map',
    ],
];
