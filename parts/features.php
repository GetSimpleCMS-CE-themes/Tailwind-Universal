<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_title = trim((string) ($section['title'] ?? ''));
$tw_lead  = trim((string) ($section['lead'] ?? ''));
$tw_items = isset($section['items']) && is_array($section['items']) ? $section['items'] : [];
if (!$tw_items) { return; }
?>
<section class="tw-section" id="features">
    <div class="<?php echo tw_container_class(); ?>">
        <?php if ($tw_title !== '' || $tw_lead !== ''): ?>
        <div class="tw-section__head">
            <?php if ($tw_title !== ''): ?><h2 class="tw-section__title"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
            <?php if ($tw_lead !== ''): ?><p class="tw-section__lead"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($tw_items as $item): ?>
            <article class="tw-card tw-feature">
                <span class="tw-feature__icon"><?php echo tw_icon((string) ($item['icon'] ?? 'layers'), 'h-5 w-5'); ?></span>
                <h3 class="tw-card__title"><?php echo tw_e($item['title'] ?? ''); ?></h3>
                <p class="tw-card__text"><?php echo tw_e($item['text'] ?? ''); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
