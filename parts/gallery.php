<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_title = trim((string) ($section['title'] ?? ''));
$tw_lead  = trim((string) ($section['lead'] ?? ''));
$tw_items = isset($section['items']) && is_array($section['items']) ? $section['items'] : [];
$tw_cols  = isset($section['columns']) ? (int) $section['columns'] : 3;
$tw_cols  = in_array($tw_cols, [2, 3, 4], true) ? $tw_cols : 3;
$tw_grid  = ['2' => 'sm:grid-cols-2', '3' => 'sm:grid-cols-2 lg:grid-cols-3', '4' => 'sm:grid-cols-2 lg:grid-cols-4'];
if (!$tw_items) { return; }
?>
<section class="tw-section" id="work">
    <div class="<?php echo tw_container_class(); ?>">
        <?php if ($tw_title !== '' || $tw_lead !== ''): ?>
        <div class="tw-section__head">
            <?php if ($tw_title !== ''): ?><h2 class="tw-section__title"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
            <?php if ($tw_lead !== ''): ?><p class="tw-section__lead"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="grid grid-cols-1 gap-5 <?php echo $tw_grid[(string) $tw_cols]; ?>">
            <?php foreach ($tw_items as $item): ?>
            <?php $image = trim((string) ($item['image'] ?? '')); ?>
            <figure class="tw-card tw-tile group">
                <?php if ($image !== ''): ?>
                <button type="button" class="tw-tile__media" data-tw-lightbox data-src="<?php echo tw_e(tw_media_url($image)); ?>" data-alt="<?php echo tw_e($item['title'] ?? ''); ?>">
                    <img src="<?php echo tw_e(tw_media_url($image)); ?>" alt="<?php echo tw_e($item['title'] ?? ''); ?>" width="900" height="700" loading="lazy">
                    <span class="tw-tile__zoom"><?php echo tw_icon('plus', 'h-5 w-5'); ?></span>
                </button>
                <?php endif; ?>
                <?php if (!empty($item['title']) || !empty($item['text'])): ?>
                <figcaption class="p-5">
                    <?php if (!empty($item['title'])): ?><h3 class="tw-card__title"><?php echo tw_e($item['title']); ?></h3><?php endif; ?>
                    <?php if (!empty($item['text'])): ?><p class="tw-card__text"><?php echo tw_e($item['text']); ?></p><?php endif; ?>
                </figcaption>
                <?php endif; ?>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
