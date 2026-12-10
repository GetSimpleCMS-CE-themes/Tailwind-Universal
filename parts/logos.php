<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_title = trim((string) ($section['title'] ?? ''));
$tw_items = isset($section['items']) && is_array($section['items']) ? $section['items'] : [];
if (!$tw_items) { return; }
?>
<section class="tw-section tw-section--tight">
    <div class="<?php echo tw_container_class(); ?>">
        <?php if ($tw_title !== ''): ?>
        <p class="tw-logos__title"><?php echo tw_e($tw_title); ?></p>
        <?php endif; ?>
        <div class="tw-logos">
            <div class="tw-logos__track">
                <?php for ($tw_pass = 0; $tw_pass < 2; $tw_pass++): ?>
                    <?php foreach ($tw_items as $logo): ?>
                    <span class="tw-logos__item" aria-hidden="<?php echo $tw_pass === 1 ? 'true' : 'false'; ?>"><?php echo tw_e($logo); ?></span>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</section>
