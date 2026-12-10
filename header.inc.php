<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
/**
 * TW Universal - header and navigation
 * Five navigation styles share one markup skeleton and differ in CSS.
 */
global $LANG;

$tw_style     = tw_nav_style();
$tw_items     = tw_menu_tree();
$tw_current   = tw_slug();
$tw_mode      = (string) tw_opt('color_mode', 'auto');
$tw_mode      = in_array($tw_mode, ['auto', 'light', 'dark'], true) ? $tw_mode : 'auto';
$tw_accent    = (string) tw_opt('accent', '#4f46e5');
$tw_accent_d  = (string) tw_opt('accent_dark', '#a5b4fc');
$tw_accent2   = (string) tw_opt('accent2', '#f59e0b');
$tw_font      = (string) tw_opt('font', 'sans');
$tw_lang      = !empty($LANG) ? str_replace('_', '-', (string) $LANG) : 'en';
$tw_radius_map = ['none' => '0rem', 'md' => '0.5rem', 'lg' => '0.75rem', 'xl' => '1rem', '2xl' => '1.25rem', '3xl' => '1.75rem'];
$tw_radius_v  = $tw_radius_map[(string) tw_opt('radius', '2xl')] ?? '1.25rem';
$tw_sticky    = (bool) tw_opt('nav_sticky', true);

$tw_cta       = tw_opt('nav_cta', []);
$tw_cta_on    = !is_array($tw_cta) || !isset($tw_cta['enabled']) || $tw_cta['enabled'];
$tw_cta_label = is_array($tw_cta) && !empty($tw_cta['label']) ? (string) $tw_cta['label'] : tw_str('contact', 'Contact');

$tw_brand     = tw_brand_html();
$tw_desc      = trim((string) get_page_meta_desc(false));
if ($tw_desc === '') {
    $tw_desc = tw_excerpt(tw_opt('footer_note', ''), 160);
}

$tw_mode_btn = '<button type="button" class="tw-icon-btn" data-tw-mode-toggle'
    . ' data-label-light="' . tw_e(tw_str('light', 'Switch to light mode')) . '"'
    . ' data-label-dark="' . tw_e(tw_str('dark', 'Switch to dark mode')) . '"'
    . ' aria-label="' . tw_e(tw_str('dark', 'Switch to dark mode')) . '">'
    . '<span class="tw-only-light">' . tw_icon('moon', 'h-5 w-5') . '</span>'
    . '<span class="tw-only-dark">' . tw_icon('sun', 'h-5 w-5') . '</span>'
    . '</button>';

$tw_burger = '<button type="button" class="tw-icon-btn lg:hidden" data-tw-drawer-open aria-controls="tw-drawer" aria-expanded="false" aria-label="' . tw_e(tw_str('open_menu', 'Open menu')) . '">'
    . tw_icon('menu', 'h-5 w-5') . '</button>';

$tw_cta_btn = '';
if ($tw_cta_on && $tw_cta_label !== '') {
    $tw_cta_btn = '<a class="tw-btn tw-btn--accent tw-btn--sm hidden sm:inline-flex" href="' . tw_e(tw_cta_url()) . '">' . tw_e($tw_cta_label) . '</a>';
}

$tw_nav_html = tw_nav_list($tw_items, $tw_current);
$tw_controls = '<div class="flex items-center gap-2">' . $tw_mode_btn . $tw_cta_btn . $tw_burger . '</div>';
?>
<!DOCTYPE html>
<html lang="<?php echo tw_e($tw_lang); ?>" data-tw-default="<?php echo tw_e($tw_mode); ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php get_page_clean_title(); ?> - <?php get_site_name(); ?></title>
    <?php if ($tw_desc !== ''): ?>
    <meta name="description" content="<?php echo tw_e($tw_desc); ?>">
    <?php endif; ?>

    <script>
    /* Colour mode before the first paint. */
    (function () {
        try {
            var root = document.documentElement;
            var saved = localStorage.getItem('tw-color-mode');
            var def = root.getAttribute('data-tw-default') || 'auto';
            var mode = (saved === 'dark' || saved === 'light') ? saved : def;
            if (mode === 'auto') {
                mode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            root.classList.toggle('dark', mode === 'dark');
            root.style.colorScheme = mode;
        } catch (e) {}
    })();
    </script>

    <link rel="stylesheet" href="<?php echo tw_e(tw_theme_file('vendor/tailwind.css')); ?>">
    <style>
        :root {
            --radius: <?php echo tw_e($tw_radius_v); ?>;
            --accent: <?php echo tw_rgb($tw_accent); ?>;
            --accent-dark: <?php echo tw_rgb($tw_accent_d); ?>;
            --accent2: <?php echo tw_rgb($tw_accent2); ?>;
        }
        .dark {
            --accent: <?php echo tw_rgb($tw_accent_d); ?>;
            --accent2: <?php echo tw_rgb($tw_accent2); ?>;
        }
    </style>
    <?php get_header(); ?>
    <?php if (function_exists('exec_action')) { exec_action('theme-header'); } ?>
</head>
<body class="<?php echo tw_e(tw_body_classes()); ?>">
<a class="tw-skip" href="#main"><?php echo tw_e(tw_str('skip', 'Skip to content')); ?></a>

<header class="tw-header tw-header--<?php echo tw_e($tw_style); ?><?php echo $tw_sticky ? ' tw-header--sticky' : ''; ?>" data-tw-header>
    <div class="<?php echo $tw_style === 'floating' ? 'mx-auto w-full max-w-[1400px] px-3 sm:px-6' : tw_container_class(); ?>">

<?php if ($tw_style === 'centered'): ?>
        <div class="flex items-center justify-between gap-4 py-4">
            <div class="w-10"></div>
            <?php echo $tw_brand; ?>
            <?php echo $tw_controls; ?>
        </div>
        <nav class="hidden justify-center border-t border-slate-200/70 py-2 lg:flex dark:border-slate-800" aria-label="<?php echo tw_e(tw_str('navigation', 'Primary menu')); ?>">
            <?php echo $tw_nav_html; ?>
        </nav>

<?php elseif ($tw_style === 'split'): ?>
        <div class="hidden items-center gap-6 py-4 lg:grid lg:grid-cols-[1fr_auto_1fr]">
            <nav class="justify-self-start" aria-label="<?php echo tw_e(tw_str('navigation', 'Primary menu')); ?>">
                <?php $tw_halves = tw_half_items($tw_items); echo tw_nav_list($tw_halves[0], $tw_current); ?>
            </nav>
            <?php echo $tw_brand; ?>
            <div class="flex items-center justify-end gap-2">
                <nav aria-label="<?php echo tw_e(tw_str('navigation', 'Primary menu')); ?>">
                    <?php echo tw_nav_list($tw_halves[1], $tw_current); ?>
                </nav>
                <?php echo $tw_mode_btn . $tw_cta_btn; ?>
            </div>
        </div>
        <div class="flex items-center justify-between py-4 lg:hidden">
            <?php echo $tw_brand; ?>
            <?php echo $tw_controls; ?>
        </div>

<?php elseif ($tw_style === 'minimal'): ?>
        <div class="flex items-center justify-between gap-4 py-4">
            <?php echo $tw_brand; ?>
            <?php echo $tw_controls; ?>
        </div>

<?php elseif ($tw_style === 'floating'): ?>
        <div class="tw-floatbar my-3 flex items-center justify-between gap-4">
            <?php echo $tw_brand; ?>
            <nav class="hidden lg:block" aria-label="<?php echo tw_e(tw_str('navigation', 'Primary menu')); ?>">
                <?php echo $tw_nav_html; ?>
            </nav>
            <?php echo $tw_controls; ?>
        </div>

<?php else: ?>
        <div class="flex items-center justify-between gap-4 py-4">
            <?php echo $tw_brand; ?>
            <div class="flex items-center gap-4">
                <nav class="hidden lg:block" aria-label="<?php echo tw_e(tw_str('navigation', 'Primary menu')); ?>">
                    <?php echo $tw_nav_html; ?>
                </nav>
                <div class="flex items-center gap-2">
                    <?php echo $tw_mode_btn . $tw_cta_btn . $tw_burger; ?>
                </div>
            </div>
        </div>
<?php endif; ?>

    </div>
</header>

<div id="tw-drawer" class="tw-drawer" data-tw-drawer hidden>
    <div class="tw-drawer__backdrop" data-tw-drawer-close></div>
    <div class="tw-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php echo tw_e(tw_str('menu', 'Menu')); ?>">
        <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-4 dark:border-slate-800">
            <?php echo $tw_brand; ?>
            <button type="button" class="tw-icon-btn" data-tw-drawer-close aria-label="<?php echo tw_e(tw_str('close', 'Close')); ?>">
                <?php echo tw_icon('close', 'h-5 w-5'); ?>
            </button>
        </div>
        <nav class="mt-4 flex-1 overflow-y-auto" aria-label="<?php echo tw_e(tw_str('navigation', 'Primary menu')); ?>">
            <?php echo tw_nav_mobile_list($tw_items, $tw_current); ?>
        </nav>
        <div class="mt-4 border-t border-slate-200 pt-4 dark:border-slate-800">
            <?php if ($tw_cta_on && $tw_cta_label !== ''): ?>
            <a class="tw-btn tw-btn--accent w-full justify-center" href="<?php echo tw_e(tw_cta_url()); ?>"><?php echo tw_e($tw_cta_label) . tw_icon('arrow-right', 'h-4 w-4'); ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<main id="main" class="tw-main">
