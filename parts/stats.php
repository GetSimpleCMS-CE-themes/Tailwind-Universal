<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_items = isset($section['items']) && is_array($section['items']) ? $section['items'] : [];
$tw_title = trim((string) ($section['title'] ?? ''));
if (!$tw_items) { return; }
?>
<section class="tw-section">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="tw-stats">
            <?php if ($tw_title !== ''): ?><h2 class="tw-section__title mb-8"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
            <dl class="grid gap-6 sm:grid-cols-3">
                <?php foreach ($tw_items as $item): ?>
                <div class="tw-stat">
                    <dt class="tw-stat__label"><?php echo tw_e($item['label'] ?? ''); ?></dt>
                    <dd class="tw-stat__value"><?php echo tw_e($item['value'] ?? ''); ?><span class="tw-stat__suffix"><?php echo tw_e($item['suffix'] ?? ''); ?></span></dd>
                </div>
                <?php endforeach; ?>
            </dl>
        </div>
    </div>
</section>
