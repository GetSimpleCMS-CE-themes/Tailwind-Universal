<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_title = trim((string) ($section['title'] ?? ''));
$tw_lead  = trim((string) ($section['lead'] ?? ''));
$tw_items = isset($section['items']) && is_array($section['items']) ? $section['items'] : [];
if (!$tw_items) { return; }
?>
<section class="tw-section tw-section--muted">
    <div class="<?php echo tw_container_class(); ?>">
        <?php if ($tw_title !== '' || $tw_lead !== ''): ?>
        <div class="tw-section__head">
            <?php if ($tw_title !== ''): ?><h2 class="tw-section__title"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
            <?php if ($tw_lead !== ''): ?><p class="tw-section__lead"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
        </div>
        <?php endif; ?>
        <ol class="grid gap-5 md:grid-cols-3">
            <?php foreach (array_values($tw_items) as $index => $item): ?>
            <li class="tw-card tw-step">
                <span class="tw-step__num" aria-hidden="true"><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                <h3 class="tw-card__title"><?php echo tw_e($item['title'] ?? ''); ?></h3>
                <p class="tw-card__text"><?php echo tw_e($item['text'] ?? ''); ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
