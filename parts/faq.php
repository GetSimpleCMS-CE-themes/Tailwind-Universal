<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_title = trim((string) ($section['title'] ?? ''));
$tw_lead  = trim((string) ($section['lead'] ?? ''));
$tw_items = isset($section['items']) && is_array($section['items']) ? $section['items'] : [];
if (!$tw_items) { return; }
?>
<section class="tw-section" id="faq">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">
            <div>
                <?php if ($tw_title !== ''): ?><h2 class="tw-section__title"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
                <?php if ($tw_lead !== ''): ?><p class="tw-section__lead"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
            </div>
            <div class="space-y-3">
                <?php foreach ($tw_items as $item): ?>
                <details class="tw-faq"<?php echo $item === reset($tw_items) ? ' open' : ''; ?>>
                    <summary class="tw-faq__q"><?php echo tw_e($item['q'] ?? ''); ?><span class="tw-faq__icon" aria-hidden="true"><?php echo tw_icon('plus', 'h-4 w-4'); ?></span></summary>
                    <div class="tw-faq__a"><?php echo tw_e($item['a'] ?? ''); ?></div>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
