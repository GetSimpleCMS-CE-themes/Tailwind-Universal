<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
/**
 * TW Universal - theme helpers for GetSimple CMS CE
 *
 * Tailwind CSS theme with editable page sections, four carousel variants,
 * five navigation styles and optional SimplePress integration.
 *
 * All functions use the tw_ prefix. GetSimple globals are only read.
 */

/* -------------------------------------------------------------------------
 * CONFIGURATION AND SIMPLEPRESS
 * ---------------------------------------------------------------------- */

if (!function_exists('tw_config_defaults')) {
    // Values exactly as written in config.inc.php, before plugin overrides.
    function tw_config_defaults()
    {
        static $defaults = null;
        if ($defaults === null) {
            $file = __DIR__ . '/config.inc.php';
            $defaults = is_file($file) ? include $file : [];
            if (!is_array($defaults)) {
                $defaults = [];
            }
        }
        return $defaults;
    }
}

if (!function_exists('tw_simplepress_active')) {
    function tw_simplepress_active()
    {
        if (!function_exists('sp_theme_option') || !function_exists('sp_active_theme')) {
            return false;
        }
        return sp_active_theme() === basename(__DIR__);
    }
}

if (!function_exists('tw_simplepress_sections')) {
    function tw_simplepress_sections()
    {
        return [
            'tw-appearance' => ['label' => 'Appearance', 'priority' => 20],
            'tw-nav'        => ['label' => 'Navigation', 'priority' => 30],
            'tw-brand'      => ['label' => 'Brand', 'priority' => 40],
            'tw-home'       => ['label' => 'Home page', 'priority' => 50],
            'tw-sections'   => ['label' => 'Home sections', 'priority' => 60],
            'tw-contact'    => ['label' => 'Footer and contact', 'priority' => 70],
        ];
    }
}

if (!function_exists('tw_simplepress_fields')) {
    function tw_simplepress_fields()
    {
        static $fields = null;
        if ($fields !== null) {
            return $fields;
        }
        $d = tw_config_defaults();
        $contact = isset($d['contact']) && is_array($d['contact']) ? $d['contact'] : [];
        $nav_cta = isset($d['nav_cta']) && is_array($d['nav_cta']) ? $d['nav_cta'] : [];
        $hero = [];
        $carousel = [];
        foreach ((array) ($d['sections'] ?? []) as $section) {
            if (($section['type'] ?? '') === 'hero') {
                $hero = $section;
            }
            if (($section['type'] ?? '') === 'carousel') {
                $carousel = $section;
            }
        }

        $fields = [
            'color_mode' => [
                'label' => 'Colour mode', 'type' => 'select', 'section' => 'tw-appearance', 'priority' => 10,
                'default' => (string) ($d['color_mode'] ?? 'auto'),
                'options' => [
                    ['value' => 'auto', 'label' => 'Follow the system'],
                    ['value' => 'light', 'label' => 'Light'],
                    ['value' => 'dark', 'label' => 'Dark'],
                ],
            ],
            'accent' => [
                'label' => 'Accent colour', 'type' => 'color', 'section' => 'tw-appearance', 'priority' => 20,
                'default' => (string) ($d['accent'] ?? '#4f46e5'),
                'description' => 'Buttons, links and highlights in light mode.',
            ],
            'accent_dark' => [
                'label' => 'Accent colour in dark mode', 'type' => 'color', 'section' => 'tw-appearance', 'priority' => 30,
                'default' => (string) ($d['accent_dark'] ?? '#a5b4fc'),
            ],
            'accent2' => [
                'label' => 'Second accent colour', 'type' => 'color', 'section' => 'tw-appearance', 'priority' => 40,
                'default' => (string) ($d['accent2'] ?? '#ec4899'),
                'description' => 'Gradients and small highlights.',
            ],
            'container' => [
                'label' => 'Content width', 'type' => 'select', 'section' => 'tw-appearance', 'priority' => 50,
                'default' => (string) ($d['container'] ?? 'default'),
                'options' => [
                    ['value' => 'default', 'label' => 'Default (1152 px)'],
                    ['value' => 'wide', 'label' => 'Wide (1400 px)'],
                    ['value' => 'narrow', 'label' => 'Narrow (896 px)'],
                ],
            ],
            'radius' => [
                'label' => 'Corner rounding', 'type' => 'select', 'section' => 'tw-appearance', 'priority' => 60,
                'default' => (string) ($d['radius'] ?? '2xl'),
                'options' => [
                    ['value' => 'none', 'label' => 'None'],
                    ['value' => 'md', 'label' => 'Medium'],
                    ['value' => 'lg', 'label' => 'Large'],
                    ['value' => 'xl', 'label' => 'Extra large'],
                    ['value' => '2xl', 'label' => 'Round'],
                    ['value' => '3xl', 'label' => 'Very round'],
                ],
            ],
            'font' => [
                'label' => 'Font', 'type' => 'select', 'section' => 'tw-appearance', 'priority' => 70,
                'default' => (string) ($d['font'] ?? 'sans'),
                'options' => [
                    ['value' => 'sans', 'label' => 'System sans'],
                    ['value' => 'serif', 'label' => 'Serif'],
                    ['value' => 'mono', 'label' => 'Monospace'],
                ],
            ],

            'nav_style' => [
                'label' => 'Navigation style', 'type' => 'select', 'section' => 'tw-nav', 'priority' => 10,
                'default' => (string) ($d['nav_style'] ?? 'floating'),
                'options' => [
                    ['value' => 'classic', 'label' => 'Classic'],
                    ['value' => 'centered', 'label' => 'Centred'],
                    ['value' => 'split', 'label' => 'Split'],
                    ['value' => 'minimal', 'label' => 'Minimal (drawer)'],
                    ['value' => 'floating', 'label' => 'Floating bar'],
                ],
            ],
            'nav_sticky' => [
                'label' => 'Keep the header pinned', 'type' => 'toggle', 'section' => 'tw-nav', 'priority' => 20,
                'default' => !empty($d['nav_sticky']) ? '1' : '0',
            ],
            'nav_cta_label' => [
                'label' => 'Header button label', 'type' => 'text', 'section' => 'tw-nav', 'priority' => 30,
                'path' => ['nav_cta', 'label'], 'default' => (string) ($nav_cta['label'] ?? ''),
            ],
            'nav_cta_enabled' => [
                'label' => 'Show the header button', 'type' => 'toggle', 'section' => 'tw-nav', 'priority' => 40,
                'path' => ['nav_cta', 'enabled'], 'default' => !empty($nav_cta['enabled']) ? '1' : '0',
            ],

            'logo_text' => [
                'label' => 'Logo text', 'type' => 'text', 'section' => 'tw-brand', 'priority' => 10,
                'default' => (string) ($d['logo_text'] ?? ''),
                'description' => 'Empty uses the site name from GetSimple.',
            ],
            'logo_image' => [
                'label' => 'Logo image', 'type' => 'image', 'section' => 'tw-brand', 'priority' => 20,
                'default' => (string) ($d['logo_image'] ?? ''), 'accept' => 'image/*',
            ],
            'tagline' => [
                'label' => 'Tagline', 'type' => 'text', 'section' => 'tw-brand', 'priority' => 30,
                'default' => (string) ($d['tagline'] ?? ''),
            ],

            'hero_variant' => [
                'label' => 'Hero layout', 'type' => 'select', 'section' => 'tw-home', 'priority' => 10,
                'section_type' => 'hero', 'field' => 'variant',
                'default' => (string) ($hero['variant'] ?? 'split'),
                'options' => [
                    ['value' => 'split', 'label' => 'Text and image'],
                    ['value' => 'centered', 'label' => 'Centred text'],
                    ['value' => 'image', 'label' => 'Full image background'],
                ],
            ],
            'hero_heading' => [
                'label' => 'Hero heading', 'type' => 'text', 'section' => 'tw-home', 'priority' => 20,
                'section_type' => 'hero', 'field' => 'heading',
                'default' => (string) ($hero['heading'] ?? ''),
                'description' => 'Empty uses the page title.',
            ],
            'hero_lead' => [
                'label' => 'Hero subheading', 'type' => 'textarea', 'section' => 'tw-home', 'priority' => 30,
                'section_type' => 'hero', 'field' => 'lead', 'rows' => 3,
                'default' => (string) ($hero['lead'] ?? ''),
            ],
            'hero_image' => [
                'label' => 'Hero image', 'type' => 'image', 'section' => 'tw-home', 'priority' => 40,
                'section_type' => 'hero', 'field' => 'image', 'accept' => 'image/*',
                'default' => (string) ($hero['image'] ?? ''),
            ],

            'carousel_variant' => [
                'label' => 'Carousel variant', 'type' => 'select', 'section' => 'tw-home', 'priority' => 50,
                'section_type' => 'carousel', 'field' => 'variant',
                'default' => (string) ($carousel['variant'] ?? 'slide'),
                'options' => [
                    ['value' => 'slide', 'label' => 'Slide'],
                    ['value' => 'fade', 'label' => 'Crossfade'],
                    ['value' => 'cards', 'label' => 'Cards row'],
                    ['value' => 'thumbs', 'label' => 'Thumbnails'],
                ],
            ],
            'carousel_autoplay' => [
                'label' => 'Carousel autoplay', 'type' => 'toggle', 'section' => 'tw-home', 'priority' => 60,
                'section_type' => 'carousel', 'field' => 'autoplay',
                'default' => !empty($carousel['autoplay']) ? '1' : '0',
            ],
            'carousel_interval' => [
                'label' => 'Autoplay interval (ms)', 'type' => 'number', 'section' => 'tw-home', 'priority' => 70,
                'section_type' => 'carousel', 'field' => 'interval', 'min' => 2000, 'max' => 20000, 'step' => 500,
                'default' => (string) ($carousel['interval'] ?? 6000),
            ],
        ];

        $toggleFields = [
            'carousel' => 'Carousel section',
            'features' => 'Features section',
            'steps' => 'Process section',
            'gallery' => 'Gallery section',
            'stats' => 'Stats section',
            'testimonials' => 'Testimonials section',
            'logos' => 'Logos section',
            'faq' => 'FAQ section',
            'cta' => 'Closing call to action',
        ];
        $priority = 10;
        foreach ($toggleFields as $type => $label) {
            $enabled = true;
            foreach ((array) ($d['sections'] ?? []) as $section) {
                if (($section['type'] ?? '') === $type) {
                    $enabled = !empty($section['enabled']);
                    break;
                }
            }
            $fields['section_' . $type] = [
                'label' => $label,
                'type' => 'toggle',
                'section' => 'tw-sections',
                'priority' => $priority,
                'section_toggle' => $type,
                'default' => $enabled ? '1' : '0',
            ];
            $priority += 10;
        }

        $footer = [
            'footer_note' => [
                'label' => 'Footer description', 'type' => 'textarea', 'section' => 'tw-contact', 'priority' => 10,
                'default' => (string) ($d['footer_note'] ?? ''), 'rows' => 3,
            ],
            'contact_email' => [
                'label' => 'Email', 'type' => 'text', 'section' => 'tw-contact', 'priority' => 20,
                'path' => ['contact', 'email'], 'default' => (string) ($contact['email'] ?? ''),
            ],
            'contact_phone' => [
                'label' => 'Phone', 'type' => 'text', 'section' => 'tw-contact', 'priority' => 30,
                'path' => ['contact', 'phone'], 'default' => (string) ($contact['phone'] ?? ''),
            ],
            'contact_address' => [
                'label' => 'Address', 'type' => 'text', 'section' => 'tw-contact', 'priority' => 40,
                'path' => ['contact', 'address'], 'default' => (string) ($contact['address'] ?? ''),
            ],
            'contact_hours' => [
                'label' => 'Opening hours', 'type' => 'text', 'section' => 'tw-contact', 'priority' => 50,
                'path' => ['contact', 'hours'], 'default' => (string) ($contact['hours'] ?? ''),
            ],
            'contact_map_url' => [
                'label' => 'Map embed URL', 'type' => 'text', 'section' => 'tw-contact', 'priority' => 60,
                'path' => ['contact', 'map_url'], 'default' => (string) ($contact['map_url'] ?? ''),
            ],
            'copyright' => [
                'label' => 'Copyright text', 'type' => 'text', 'section' => 'tw-contact', 'priority' => 70,
                'default' => (string) ($d['copyright'] ?? ''),
            ],
            'credits' => [
                'label' => 'Show the GetSimple CMS credit', 'type' => 'toggle', 'section' => 'tw-contact', 'priority' => 80,
                'default' => !empty($d['credits']) ? '1' : '0',
            ],
            'back_to_top' => [
                'label' => 'Back to top button', 'type' => 'toggle', 'section' => 'tw-contact', 'priority' => 90,
                'default' => !empty($d['back_to_top']) ? '1' : '0',
            ],
            'breadcrumbs' => [
                'label' => 'Breadcrumbs above the content', 'type' => 'toggle', 'section' => 'tw-contact', 'priority' => 100,
                'default' => !empty($d['breadcrumbs']) ? '1' : '0',
            ],
        ];

        $fields += $footer;
        return $fields;
    }
}

if (!function_exists('tw_simplepress_value')) {
    function tw_simplepress_value($value, $def)
    {
        $type = isset($def['type']) ? (string) $def['type'] : 'text';
        $default = isset($def['default']) ? $def['default'] : '';

        if ($type === 'color') {
            $color = is_string($value) ? trim($value) : '';
            if ($color === '') {
                return $default;
            }
            return preg_match('/^#[0-9a-f]{3,8}$/i', $color) ? $color : $default;
        }

        if ($type === 'select') {
            $allowed = [];
            foreach ((array) ($def['options'] ?? []) as $option) {
                if (isset($option['value'])) {
                    $allowed[] = (string) $option['value'];
                }
            }
            $value = (string) $value;
            return in_array($value, $allowed, true) ? $value : (string) $default;
        }

        if ($type === 'toggle') {
            if (is_bool($value)) {
                return $value;
            }
            $value = strtolower(trim((string) $value));
            if (in_array($value, ['1', 'true', 'on', 'yes'], true)) {
                return true;
            }
            if (in_array($value, ['0', 'false', 'off', 'no', ''], true)) {
                return false;
            }
            return !empty($default) && $default !== '0';
        }

        if ($type === 'number') {
            $number = (int) $value;
            if (isset($def['min']) && $number < (int) $def['min']) {
                $number = (int) $def['min'];
            }
            if (isset($def['max']) && $number > (int) $def['max']) {
                $number = (int) $def['max'];
            }
            return $number;
        }

        return is_scalar($value) ? (string) $value : (string) $default;
    }
}

if (!function_exists('tw_config')) {
    function tw_config()
    {
        static $config = null;
        if ($config !== null) {
            return $config;
        }
        $config = tw_config_defaults();
        if (!tw_simplepress_active()) {
            return $config;
        }
        foreach (tw_simplepress_fields() as $key => $def) {
            $value = sp_theme_option('tw_' . $key, $def['default']);
            $value = tw_simplepress_value($value, $def);

            if (!empty($def['section_toggle'])) {
                foreach ((array) ($config['sections'] ?? []) as $index => $section) {
                    if (($section['type'] ?? '') === $def['section_toggle']) {
                        $config['sections'][$index]['enabled'] = (bool) $value;
                    }
                }
                continue;
            }

            if (!empty($def['section_type']) && !empty($def['field'])) {
                foreach ((array) ($config['sections'] ?? []) as $index => $section) {
                    if (($section['type'] ?? '') === $def['section_type']) {
                        $config['sections'][$index][$def['field']] = $value;
                    }
                }
                continue;
            }

            if (!empty($def['path']) && is_array($def['path'])) {
                $ref = &$config;
                $last = count($def['path']) - 1;
                foreach ($def['path'] as $index => $segment) {
                    if ($index === $last) {
                        $ref[$segment] = $value;
                        break;
                    }
                    if (!isset($ref[$segment]) || !is_array($ref[$segment])) {
                        $ref[$segment] = [];
                    }
                    $ref = &$ref[$segment];
                }
                unset($ref);
                continue;
            }

            $config[$key] = $value;
        }
        return $config;
    }
}

if (!function_exists('tw_simplepress_register')) {
    function tw_simplepress_register()
    {
        static $done = false;
        if ($done || !function_exists('sp_customizer_add_setting')) {
            return;
        }
        $done = true;
        foreach (tw_simplepress_sections() as $id => $section) {
            if (function_exists('sp_customizer_add_section')) {
                sp_customizer_add_section($id, $section['label'], ['priority' => $section['priority']]);
            }
        }
        foreach (tw_simplepress_fields() as $key => $def) {
            $args = [
                'label' => $def['label'],
                'type' => $def['type'],
                'default' => $def['default'],
                'section' => $def['section'],
                'priority' => isset($def['priority']) ? $def['priority'] : 10,
                'description' => isset($def['description']) ? $def['description'] : '',
            ];
            foreach (['options', 'min', 'max', 'step', 'accept', 'rows'] as $extra) {
                if (isset($def[$extra])) {
                    $args[$extra] = $def[$extra];
                }
            }
            sp_customizer_add_setting('tw_' . $key, $args);
        }
    }
}

tw_simplepress_register();

/* -------------------------------------------------------------------------
 * BASICS
 * ---------------------------------------------------------------------- */

if (!function_exists('tw_opt')) {
    function tw_opt($key, $default = '')
    {
        $config = tw_config();
        return array_key_exists($key, $config) ? $config[$key] : $default;
    }
}

if (!function_exists('tw_str')) {
    function tw_str($key, $fallback = '')
    {
        $strings = tw_opt('strings', []);
        if (is_array($strings) && isset($strings[$key]) && $strings[$key] !== '') {
            return $strings[$key];
        }
        return $fallback !== '' ? $fallback : $key;
    }
}

if (!function_exists('tw_e')) {
    function tw_e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tw_theme_url')) {
    function tw_theme_url()
    {
        return function_exists('get_theme_url') ? rtrim(get_theme_url(false), '/') : '';
    }
}

if (!function_exists('tw_theme_file')) {
    function tw_theme_file($relative)
    {
        $relative = ltrim((string) $relative, '/');
        $absolute = __DIR__ . '/' . $relative;
        $version = is_file($absolute) ? '?v=' . filemtime($absolute) : '';
        return tw_theme_url() . '/' . $relative . $version;
    }
}

if (!function_exists('tw_media_url')) {
    function tw_media_url($path)
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $path) || strpos($path, 'data:') === 0 || strpos($path, '/') === 0) {
            return $path;
        }
        return tw_theme_url() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('tw_rgb')) {
    // "#4f46e5" becomes "79 70 229" for rgb(var(--accent) / .5).
    function tw_rgb($hex, $fallback = '79 70 229')
    {
        $hex = ltrim(trim((string) $hex), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (!preg_match('/^[0-9a-f]{6}$/i', $hex)) {
            return $fallback;
        }
        return hexdec(substr($hex, 0, 2)) . ' ' . hexdec(substr($hex, 2, 2)) . ' ' . hexdec(substr($hex, 4, 2));
    }
}

if (!function_exists('tw_slug')) {
    function tw_slug()
    {
        $slug = function_exists('get_page_slug') ? (string) get_page_slug(false) : '';
        return $slug === '' ? 'index' : $slug;
    }
}

if (!function_exists('tw_is_home')) {
    function tw_is_home()
    {
        return tw_slug() === 'index';
    }
}

if (!function_exists('tw_template_name')) {
    function tw_template_name()
    {
        $template = function_exists('get_page_template') ? (string) get_page_template() : '';
        return $template !== '' ? $template : 'template.php';
    }
}

if (!function_exists('tw_is_admin')) {
    function tw_is_admin()
    {
        if (function_exists('is_logged_in')) {
            return (bool) is_logged_in();
        }
        return !empty($_COOKIE['GS_ADMIN_USERNAME']);
    }
}

if (!function_exists('tw_container_class')) {
    function tw_container_class()
    {
        $width = (string) tw_opt('container', 'default');
        if ($width === 'wide') {
            return 'mx-auto w-full max-w-[1400px] px-5 sm:px-8';
        }
        if ($width === 'narrow') {
            return 'mx-auto w-full max-w-4xl px-5 sm:px-8';
        }
        return 'mx-auto w-full max-w-6xl px-5 sm:px-8';
    }
}

if (!function_exists('tw_radius_class')) {
    function tw_radius_class($prefix = 'rounded')
    {
        $radius = (string) tw_opt('radius', '2xl');
        $values = ['none' => $prefix . '-none', 'md' => $prefix . '-md', 'lg' => $prefix . '-lg', 'xl' => $prefix . '-xl', '2xl' => $prefix . '-2xl', '3xl' => $prefix . '-3xl'];
        return isset($values[$radius]) ? $values[$radius] : $prefix . '-2xl';
    }
}

if (!function_exists('tw_body_classes')) {
    function tw_body_classes()
    {
        $font = (string) tw_opt('font', 'sans');
        $font = in_array($font, ['sans', 'serif', 'mono'], true) ? $font : 'sans';
        $classes = ['tw-body', 'font-' . $font, 'nav-' . tw_nav_style(), 'tpl-' . str_replace('.php', '', tw_template_name()), 'page-' . tw_slug()];
        if (tw_opt('nav_sticky', true)) {
            $classes[] = 'has-sticky';
        }
        return implode(' ', $classes);
    }
}

if (!function_exists('tw_year')) {
    function tw_year()
    {
        $copyright = trim((string) tw_opt('copyright', ''));
        return $copyright !== '' ? $copyright : date('Y');
    }
}

/* -------------------------------------------------------------------------
 * MENU AND NAVIGATION
 * ---------------------------------------------------------------------- */

if (!function_exists('tw_menu_flat')) {
    function tw_menu_flat()
    {
        static $items = null;
        if ($items !== null) {
            return $items;
        }
        $items = [];
        if (!function_exists('menu_data')) {
            return $items;
        }
        $data = menu_data();
        if (!is_array($data)) {
            return $items;
        }
        foreach ($data as $page) {
            if ((string) $page['menu_status'] !== 'Y') {
                continue;
            }
            if ((string) $page['private'] === 'Y' && !tw_is_admin()) {
                continue;
            }
            $items[] = [
                'slug'   => (string) $page['slug'],
                'title'  => (string) $page['title'],
                'label'  => trim((string) $page['menu_text']) !== '' ? trim((string) $page['menu_text']) : (string) $page['title'],
                'url'    => (string) $page['url'],
                'parent' => trim((string) $page['parent_slug']),
            ];
        }
        return $items;
    }
}

if (!function_exists('tw_menu_branch')) {
    function tw_menu_branch(array $items, $parent, $depth = 0)
    {
        $out = [];
        if ($depth > 3) {
            return $out;
        }
        foreach ($items as $item) {
            if ($item['parent'] !== $parent) {
                continue;
            }
            $out[] = [
                'slug'     => $item['slug'],
                'title'    => $item['title'],
                'label'    => $item['label'],
                'url'      => $item['url'],
                'children' => tw_menu_branch($items, $item['slug'], $depth + 1),
            ];
        }
        return $out;
    }
}

if (!function_exists('tw_menu_tree')) {
    function tw_menu_tree()
    {
        static $tree = null;
        if ($tree !== null) {
            return $tree;
        }
        $flat = tw_menu_flat();
        foreach ($flat as $index => $item) {
            if ($item['parent'] === '' || $item['parent'] === '0') {
                $flat[$index]['parent'] = '';
            }
        }
        $tree = tw_menu_branch($flat, '');
        return $tree;
    }
}

if (!function_exists('tw_url_for_slug')) {
    function tw_url_for_slug($slug)
    {
        foreach (tw_menu_flat() as $item) {
            if ($item['slug'] === $slug) {
                return $item['url'];
            }
        }
        return function_exists('find_url') ? find_url($slug, '', 'relative') : '#';
    }
}

if (!function_exists('tw_nav_is_active')) {
    function tw_nav_is_active(array $item, $current)
    {
        if ($item['slug'] === $current) {
            return true;
        }
        foreach ($item['children'] as $child) {
            if (tw_nav_is_active($child, $current)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('tw_nav_style')) {
    function tw_nav_style()
    {
        $style = (string) tw_opt('nav_style', 'floating');
        return in_array($style, ['classic', 'centered', 'split', 'minimal', 'floating'], true) ? $style : 'classic';
    }
}

if (!function_exists('tw_half_items')) {
    function tw_half_items(array $items)
    {
        $half = (int) ceil(count($items) / 2);
        return [array_slice($items, 0, $half), array_slice($items, $half)];
    }
}

if (!function_exists('tw_nav_link_classes')) {
    function tw_nav_link_classes($active)
    {
        $base = 'tw-nav-link inline-flex items-center gap-1 rounded-full px-3 py-2 text-sm font-medium transition';
        return $active ? $base . ' is-active' : $base;
    }
}

if (!function_exists('tw_nav_list')) {
    /**
     * Desktop navigation list.
     *
     * @param array  $items   menu branches
     * @param string $current current page slug
     * @param int    $depth   nesting level
     */
    function tw_nav_list(array $items, $current, $depth = 0)
    {
        if (!$items) {
            return '';
        }
        $classes = $depth === 0
            ? 'flex items-center gap-1'
            : 'tw-submenu invisible absolute left-0 top-full z-50 mt-2 min-w-56 origin-top-left rounded-2xl border border-slate-200/80 bg-white/95 p-2 opacity-0 shadow-xl shadow-slate-900/10 backdrop-blur transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 dark:border-slate-700/80 dark:bg-slate-900/95';

        $html = '<ul class="' . $classes . '">';
        foreach ($items as $item) {
            $active = tw_nav_is_active($item, $current);
            $hasChildren = !empty($item['children']);
            $label = tw_e($item['label']);
            $url = tw_e($item['url']);
            if ($depth === 0) {
                if (!$hasChildren) {
                    $html .= '<li><a class="' . tw_nav_link_classes($active) . '"' . ($active ? ' aria-current="page"' : '') . ' href="' . $url . '">' . $label . '</a></li>';
                } else {
                    $html .= '<li class="group relative">';
                    $html .= '<a class="' . tw_nav_link_classes($active) . '" href="' . $url . '">' . $label . tw_icon('chevron-down', 'h-3.5 w-3.5 opacity-60') . '</a>';
                    $html .= tw_nav_list($item['children'], $current, 1);
                    $html .= '</li>';
                }
                continue;
            }
            $linkClass = 'block rounded-xl px-3 py-2 text-sm transition hover:bg-slate-100 dark:hover:bg-slate-800' . ($active ? ' is-active font-semibold' : '');
            if (!$hasChildren) {
                $html .= '<li><a class="' . $linkClass . '"' . ($active ? ' aria-current="page"' : '') . ' href="' . $url . '">' . $label . '</a></li>';
            } else {
                $html .= '<li class="group/nested relative">';
                $html .= '<a class="' . $linkClass . ' flex items-center justify-between gap-3" href="' . $url . '">' . $label . tw_icon('chevron-right', 'h-3.5 w-3.5 opacity-60') . '</a>';
                $html .= '<ul class="invisible absolute left-full top-0 z-50 ml-1 min-w-52 rounded-2xl border border-slate-200/80 bg-white/95 p-2 opacity-0 shadow-xl backdrop-blur transition group-hover/nested:visible group-hover/nested:opacity-100 dark:border-slate-700/80 dark:bg-slate-900/95">';
                foreach ($item['children'] as $child) {
                    $childActive = tw_nav_is_active($child, $current);
                    $html .= '<li><a class="block rounded-xl px-3 py-2 text-sm transition hover:bg-slate-100 dark:hover:bg-slate-800' . ($childActive ? ' is-active font-semibold' : '') . '" href="' . tw_e($child['url']) . '">' . tw_e($child['label']) . '</a></li>';
                }
                $html .= '</ul></li>';
            }
        }
        $html .= '</ul>';
        return $html;
    }
}

if (!function_exists('tw_nav_mobile_list')) {
    function tw_nav_mobile_list(array $items, $current, $depth = 0)
    {
        if (!$items) {
            return '';
        }
        $html = '<ul class="' . ($depth === 0 ? 'space-y-1' : 'mt-1 space-y-1 border-l border-slate-200 pl-4 dark:border-slate-700') . '">';
        foreach ($items as $item) {
            $active = tw_nav_is_active($item, $current);
            $hasChildren = !empty($item['children']);
            $label = tw_e($item['label']);
            $url = tw_e($item['url']);
            if (!$hasChildren) {
                $html .= '<li><a class="tw-mobile-link' . ($active ? ' is-active' : '') . '" href="' . $url . '">' . $label . '</a></li>';
                continue;
            }
            $html .= '<li><details class="tw-mobile-group">';
            $html .= '<summary class="tw-mobile-link cursor-pointer justify-between' . ($active ? ' is-active' : '') . '">' . $label . tw_icon('chevron-down', 'h-4 w-4 opacity-60 transition group-open:rotate-180') . '</summary>';
            $html .= tw_nav_mobile_list($item['children'], $current, $depth + 1);
            $html .= '</details></li>';
        }
        $html .= '</ul>';
        return $html;
    }
}

if (!function_exists('tw_brand_html')) {
    function tw_brand_html()
    {
        $siteName = trim((string) tw_opt('logo_text', '')) !== '' ? (string) tw_opt('logo_text') : get_site_name(false);
        $logo = trim((string) tw_opt('logo_image', ''));
        $tagline = trim((string) tw_opt('tagline', ''));
        $home = get_site_url(false);

        $html = '<a class="tw-brand group" href="' . tw_e($home) . '">';
        if ($logo !== '') {
            $html .= '<img class="tw-brand__img h-10 w-auto" src="' . tw_e(tw_media_url($logo)) . '" alt="' . tw_e($siteName) . '">';
        } else {
            $initial = function_exists('mb_substr') ? mb_substr($siteName, 0, 1, 'UTF-8') : substr($siteName, 0, 1);
            $html .= '<span class="tw-brand__mark" aria-hidden="true">' . tw_e($initial) . '</span>';
        }
        $html .= '<span class="flex flex-col leading-tight">';
        $html .= '<span class="tw-brand__name">' . tw_e($siteName) . '</span>';
        if ($tagline !== '') {
            $html .= '<span class="tw-brand__tag">' . tw_e($tagline) . '</span>';
        }
        $html .= '</span></a>';
        return $html;
    }
}

if (!function_exists('tw_cta_url')) {
    function tw_cta_url()
    {
        $cta = tw_opt('nav_cta', []);
        $url = isset($cta['url']) ? trim((string) $cta['url']) : '';
        return $url !== '' ? $url : tw_contact_url();
    }
}

/* -------------------------------------------------------------------------
 * CONTACT AND LINKS
 * ---------------------------------------------------------------------- */

if (!function_exists('tw_contact_url')) {
    function tw_contact_url()
    {
        $preferred = ['contact', 'kontakt'];
        foreach (tw_menu_flat() as $item) {
            if (in_array($item['slug'], $preferred, true)) {
                return $item['url'];
            }
        }
        foreach (tw_menu_flat() as $item) {
            if (stripos($item['title'], 'contact') !== false || stripos($item['title'], 'kontakt') !== false) {
                return $item['url'];
            }
        }
        return function_exists('find_url') ? find_url('contact', '', 'relative') : '#';
    }
}

if (!function_exists('tw_contact')) {
    function tw_contact()
    {
        $contact = tw_opt('contact', []);
        return is_array($contact) ? $contact : [];
    }
}

if (!function_exists('tw_link_url')) {
    function tw_link_url($url)
    {
        $url = trim((string) $url);
        return $url !== '' ? $url : tw_contact_url();
    }
}

/* -------------------------------------------------------------------------
 * ICONS
 * ---------------------------------------------------------------------- */

if (!function_exists('tw_icon')) {
    function tw_icon($name, $class = 'h-5 w-5')
    {
        $paths = [
            'layers'      => '<path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="m2 13 10 5 10-5"/><path d="m2 18 10 5 10-5"/>',
            'bolt'        => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/>',
            'shield'      => '<path d="M12 3 4 6v6c0 4.4 3.4 8.2 8 9 4.6-.8 8-4.6 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/>',
            'star'        => '<path d="m12 3 2.6 5.6 6 .8-4.4 4.2 1.1 6-5.3-3-5.3 3 1.1-6L3.4 9.4l6-.8L12 3Z"/>',
            'users'       => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/><path d="M16 3.1a4 4 0 0 1 0 7.8"/>',
            'check'       => '<path d="m4 12 5 5L20 6"/>',
            'grid'        => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
            'sparkles'    => '<path d="m12 3 1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4L12 3Z"/><path d="M18.5 15 19.5 17.5 22 18.5l-2.5 1L18.5 22l-1-2.5L15 18.5l2.5-1 1-2.5Z"/>',
            'chart'       => '<path d="M3 3v18h18"/><path d="M7 15l4-5 3 3 5-7"/>',
            'globe'       => '<circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8"/><path d="M12 3a15 15 0 0 0 0 18 15 15 0 0 0 0-18Z"/>',
            'heart'       => '<path d="M19.5 12.6 12 20l-7.5-7.4a5 5 0 0 1 7-7.1l.5.5.5-.5a5 5 0 0 1 7 7.1Z"/>',
            'clock'       => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'mail'        => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="m2 7 10 6 10-6"/>',
            'phone'       => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>',
            'pin'         => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
            'arrow-right' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
            'arrow-left'  => '<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>',
            'arrow-up'    => '<path d="M12 19V5"/><path d="m6 11 6-6 6 6"/>',
            'chevron-down'=> '<path d="m6 9 6 6 6-6"/>',
            'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
            'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close'       => '<path d="M6 6l12 12M18 6 6 18"/>',
            'sun'         => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
            'moon'        => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>',
            'quote'       => '<path d="M9 7H5a2 2 0 0 0-2 2v4h4l-2 4M20 7h-4a2 2 0 0 0-2 2v4h4l-2 4"/>',
            'plus'        => '<path d="M12 5v14M5 12h14"/>',
            'play'        => '<path d="m8 5 11 7-11 7V5Z"/>',
            'external'    => '<path d="M14 3h7v7"/><path d="M21 3 10 14"/><path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/>',
        ];
        $body = isset($paths[$name]) ? $paths[$name] : $paths['layers'];
        return '<svg class="' . tw_e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
    }
}

/* -------------------------------------------------------------------------
 * BUTTONS AND CONTENT HELPERS
 * ---------------------------------------------------------------------- */

if (!function_exists('tw_button')) {
    function tw_button(array $item, $defaultStyle = 'accent')
    {
        $label = isset($item['label']) ? trim((string) $item['label']) : '';
        if ($label === '') {
            return '';
        }
        $url = tw_link_url($item['url'] ?? '');
        $style = isset($item['style']) ? (string) $item['style'] : $defaultStyle;
        $classes = [
            'accent'  => 'tw-btn tw-btn--accent',
            'outline' => 'tw-btn tw-btn--outline',
            'ghost'   => 'tw-btn tw-btn--ghost',
            'soft'    => 'tw-btn tw-btn--soft',
        ];
        $class = isset($classes[$style]) ? $classes[$style] : $classes['accent'];
        return '<a class="' . $class . '" href="' . tw_e($url) . '">' . tw_e($label) . tw_icon('arrow-right', 'h-4 w-4') . '</a>';
    }
}

if (!function_exists('tw_buttons_html')) {
    function tw_buttons_html(array $buttons, $defaultStyle = 'accent')
    {
        $html = '';
        foreach ($buttons as $button) {
            if (is_array($button)) {
                $html .= tw_button($button, $defaultStyle);
            }
        }
        return $html;
    }
}

if (!function_exists('tw_page_xml')) {
    function tw_page_xml()
    {
        if (isset($GLOBALS['data_index']) && is_array($GLOBALS['data_index'])) {
            return $GLOBALS['data_index'];
        }
        return [];
    }
}

if (!function_exists('tw_page_excerpt')) {
    function tw_page_excerpt($length = 160)
    {
        $data = tw_page_xml();
        $text = '';
        if (isset($data['content'])) {
            $text = strip_tags((string) $data['content']);
        }
        if ($text === '' && isset($GLOBALS['content'])) {
            $text = strip_tags((string) $GLOBALS['content']);
        }
        $text = trim(preg_replace('/\s+/', ' ', $text));
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $length) {
            return rtrim(mb_substr($text, 0, $length, 'UTF-8'), " ,.;:") . '…';
        }
        return $text;
    }
}

if (!function_exists('tw_excerpt')) {
    function tw_excerpt($text, $length = 140)
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $length) {
            return rtrim(mb_substr($text, 0, $length, 'UTF-8'), " ,.;:") . '…';
        }
        return $text;
    }
}

if (!function_exists('tw_hero_headline')) {
    function tw_hero_headline()
    {
        $section = tw_section('hero');
        $heading = isset($section['heading']) ? trim((string) $section['heading']) : '';
        if ($heading !== '') {
            return $heading;
        }
        return function_exists('get_page_clean_title') ? get_page_clean_title(false) : get_site_name(false);
    }
}

if (!function_exists('tw_hero_lead')) {
    function tw_hero_lead()
    {
        $section = tw_section('hero');
        $lead = isset($section['lead']) ? trim((string) $section['lead']) : '';
        if ($lead !== '') {
            return $lead;
        }
        return tw_page_excerpt(180);
    }
}

if (!function_exists('tw_section')) {
    function tw_section($type)
    {
        foreach ((array) tw_opt('sections', []) as $section) {
            if (isset($section['type']) && $section['type'] === $type) {
                return $section;
            }
        }
        return [];
    }
}

if (!function_exists('tw_sections')) {
    /**
     * Enabled sections in display order.
     *
     * @param string $preset default | showcase | portfolio
     */
    function tw_sections($preset = 'default')
    {
        static $cache = [];
        if (isset($cache[$preset])) {
            return $cache[$preset];
        }
        $all = (array) tw_opt('sections', []);
        $valid = ['hero', 'carousel', 'features', 'steps', 'gallery', 'stats', 'testimonials', 'logos', 'faq', 'cta'];
        $byType = [];
        foreach ($all as $section) {
            if (!is_array($section) || !isset($section['type']) || !in_array($section['type'], $valid, true)) {
                continue;
            }
            if (!isset($section['enabled'])) {
                $section['enabled'] = true;
            }
            $byType[$section['type']] = $section;
        }
        if ($preset === 'default') {
            $out = [];
            foreach ($all as $section) {
                if (!is_array($section) || !isset($section['type']) || !array_key_exists($section['type'], $byType)) {
                    continue;
                }
                $normalized = $byType[$section['type']];
                if (!empty($normalized['enabled'])) {
                    $out[] = $normalized;
                }
            }
            $cache[$preset] = $out;
            return $out;
        }
        $orders = [
            'showcase'  => ['carousel', 'features', 'stats', 'gallery', 'testimonials', 'logos', 'cta'],
            'portfolio' => ['hero', 'gallery', 'features', 'testimonials', 'cta'],
        ];
        $out = [];
        foreach ($orders[$preset] as $type) {
            if (!isset($byType[$type]) || empty($byType[$type]['enabled'])) {
                continue;
            }
            $section = $byType[$type];
            if ($preset === 'showcase' && $type === 'carousel') {
                $section['height'] = 'screen';
                $section['title'] = '';
                $section['lead'] = '';
            }
            if ($preset === 'portfolio' && $type === 'gallery') {
                $section['title'] = isset($section['title']) ? $section['title'] : '';
                $section['columns'] = 2;
            }
            $out[] = $section;
        }
        $cache[$preset] = $out;
        return $out;
    }
}

if (!function_exists('tw_render_sections')) {
    function tw_render_sections($preset = 'default')
    {
        foreach (tw_sections($preset) as $section) {
            $type = $section['type'];
            $file = __DIR__ . '/parts/' . $type . '.php';
            if (is_file($file)) {
                include $file;
            }
        }
    }
}

if (!function_exists('tw_part')) {
    function tw_part($name, array $vars = [])
    {
        $file = __DIR__ . '/parts/' . $name . '.php';
        if (!is_file($file)) {
            return;
        }
        extract($vars, EXTR_SKIP);
        include $file;
    }
}

if (!function_exists('tw_breadcrumbs')) {
    function tw_breadcrumbs()
    {
        if (!tw_opt('breadcrumbs', true) || tw_is_home()) {
            return '';
        }
        $current = tw_slug();
        $flat = tw_menu_flat();
        $bySlug = [];
        foreach ($flat as $item) {
            $bySlug[$item['slug']] = $item;
        }
        $trail = [];
        $slug = $current;
        $guard = 0;
        while ($slug !== '' && isset($bySlug[$slug]) && $guard < 6) {
            array_unshift($trail, $bySlug[$slug]);
            $slug = $bySlug[$slug]['parent'];
            $guard++;
        }

        $html = '<nav class="tw-crumbs" aria-label="' . tw_e(tw_str('breadcrumb', 'Breadcrumb')) . '"><ol>';
        $html .= '<li><a href="' . tw_e(get_site_url(false)) . '">' . tw_e(tw_str('home', 'Home')) . '</a></li>';
        foreach ($trail as $index => $item) {
            $last = $index === count($trail) - 1;
            $html .= '<li>';
            if ($last) {
                $html .= '<span aria-current="page">' . tw_e($item['label']) . '</span>';
            } else {
                $html .= '<a href="' . tw_e($item['url']) . '">' . tw_e($item['label']) . '</a>';
            }
            $html .= '</li>';
        }
        $html .= '</ol></nav>';
        return $html;
    }
}

if (!function_exists('tw_sidebar_links')) {
    function tw_sidebar_links()
    {
        $current = tw_slug();
        $html = '';
        foreach (tw_menu_flat() as $item) {
            if ($item['parent'] !== '') {
                continue;
            }
            $active = $item['slug'] === $current;
            $html .= '<li><a class="tw-side-link' . ($active ? ' is-active' : '') . '" href="' . tw_e($item['url']) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tw_e($item['label']) . tw_icon('arrow-right', 'h-4 w-4 opacity-50') . '</a></li>';
        }
        return $html;
    }
}

if (!function_exists('tw_page_cta')) {
    function tw_page_cta()
    {
        $section = tw_section('cta');
        if (!empty($section['enabled'])) {
            tw_part('cta', ['section' => $section]);
        }
    }
}
