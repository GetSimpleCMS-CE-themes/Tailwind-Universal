<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_title = trim((string) ($section['title'] ?? ''));
$tw_lead  = trim((string) ($section['lead'] ?? ''));
$tw_items = isset($section['items']) && is_array($section['items']) ? $section['items'] : [];
if (!$tw_items) { return; }
?>
<section class="tw-section tw-section--muted" id="testimonials">
    <div class="<?php echo tw_container_class(); ?>">
        <?php if ($tw_title !== '' || $tw_lead !== ''): ?>
        <div class="tw-section__head">
            <?php if ($tw_title !== ''): ?><h2 class="tw-section__title"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
            <?php if ($tw_lead !== ''): ?><p class="tw-section__lead"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($tw_items as $item): ?>
            <?php
                $name = trim((string) ($item['name'] ?? ''));
                $initial = $name !== '' ? (function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1)) : '?';
            ?>
            <figure class="tw-card tw-quote">
                <span class="tw-quote__mark" aria-hidden="true"><?php echo tw_icon('quote', 'h-6 w-6'); ?></span>
                <blockquote class="tw-quote__text"><?php echo tw_e($item['quote'] ?? ''); ?></blockquote>
                <figcaption class="tw-quote__author">
                    <span class="tw-avatar" aria-hidden="true"><?php echo tw_e($initial); ?></span>
                    <span>
                        <span class="block text-sm font-semibold text-slate-900 dark:text-white"><?php echo tw_e($name); ?></span>
                        <span class="block text-xs text-slate-500 dark:text-slate-400"><?php echo tw_e($item['role'] ?? ''); ?></span>
                    </span>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
