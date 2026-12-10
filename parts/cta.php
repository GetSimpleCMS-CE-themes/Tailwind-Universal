<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_title = trim((string) ($section['title'] ?? ''));
$tw_text  = trim((string) ($section['text'] ?? ''));
$tw_label = trim((string) ($section['label'] ?? ''));
$tw_url   = trim((string) ($section['url'] ?? ''));
?>
<section class="tw-section">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="tw-cta">
            <div class="tw-cta__glow" aria-hidden="true"></div>
            <div class="relative max-w-2xl">
                <?php if ($tw_title !== ''): ?><h2 class="tw-cta__title"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
                <?php if ($tw_text !== ''): ?><p class="tw-cta__text"><?php echo tw_e($tw_text); ?></p><?php endif; ?>
                <?php if ($tw_label !== ''): ?>
                <a class="tw-btn tw-btn--light mt-7" href="<?php echo tw_e(tw_link_url($tw_url)); ?>"><?php echo tw_e($tw_label); ?><?php echo tw_icon('arrow-right', 'h-4 w-4'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
