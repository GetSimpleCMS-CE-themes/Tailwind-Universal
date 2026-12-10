<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_variant = isset($section['variant']) ? (string) $section['variant'] : 'split';
$tw_variant = in_array($tw_variant, ['split', 'centered', 'image'], true) ? $tw_variant : 'split';
$tw_eyebrow = trim((string) ($section['eyebrow'] ?? ''));
$tw_heading = tw_hero_headline();
$tw_lead    = tw_hero_lead();
$tw_image   = trim((string) ($section['image'] ?? ''));
$tw_buttons = isset($section['buttons']) && is_array($section['buttons']) ? $section['buttons'] : [];
?>
<?php if ($tw_variant === 'image' && $tw_image !== ''): ?>
<section class="tw-hero tw-hero--image">
    <img class="tw-hero__bg" src="<?php echo tw_e(tw_media_url($tw_image)); ?>" alt="" width="1600" height="900" fetchpriority="high">
    <div class="tw-hero__veil"></div>
    <div class="<?php echo tw_container_class(); ?> tw-hero__inner">
        <div class="max-w-2xl">
            <?php if ($tw_eyebrow !== ''): ?><p class="tw-eyebrow tw-eyebrow--light"><?php echo tw_e($tw_eyebrow); ?></p><?php endif; ?>
            <h1 class="tw-hero__title tw-hero__title--light"><?php echo tw_e($tw_heading); ?></h1>
            <?php if ($tw_lead !== ''): ?><p class="tw-hero__lead tw-hero__lead--light"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
            <?php if ($tw_buttons): ?><div class="mt-8 flex flex-wrap gap-3"><?php echo tw_buttons_html($tw_buttons); ?></div><?php endif; ?>
        </div>
    </div>
</section>
<?php elseif ($tw_variant === 'centered'): ?>
<section class="tw-hero tw-hero--centered">
    <div class="tw-hero__glow" aria-hidden="true"></div>
    <div class="<?php echo tw_container_class(); ?> tw-hero__inner text-center">
        <div class="mx-auto max-w-3xl">
            <?php if ($tw_eyebrow !== ''): ?><p class="tw-eyebrow mx-auto"><?php echo tw_e($tw_eyebrow); ?></p><?php endif; ?>
            <h1 class="tw-hero__title"><?php echo tw_e($tw_heading); ?></h1>
            <?php if ($tw_lead !== ''): ?><p class="tw-hero__lead mx-auto"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
            <?php if ($tw_buttons): ?><div class="mt-8 flex flex-wrap justify-center gap-3"><?php echo tw_buttons_html($tw_buttons); ?></div><?php endif; ?>
        </div>
    </div>
</section>
<?php else: ?>
<section class="tw-hero tw-hero--split">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
            <div>
                <?php if ($tw_eyebrow !== ''): ?><p class="tw-eyebrow"><?php echo tw_e($tw_eyebrow); ?></p><?php endif; ?>
                <h1 class="tw-hero__title"><?php echo tw_e($tw_heading); ?></h1>
                <?php if ($tw_lead !== ''): ?><p class="tw-hero__lead"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
                <?php if ($tw_buttons): ?><div class="mt-8 flex flex-wrap gap-3"><?php echo tw_buttons_html($tw_buttons); ?></div><?php endif; ?>
            </div>
            <div class="relative">
                <div class="tw-hero__blob" aria-hidden="true"></div>
                <?php if ($tw_image !== ''): ?>
                <img class="tw-hero__media" src="<?php echo tw_e(tw_media_url($tw_image)); ?>" alt="" width="1200" height="900" fetchpriority="high">
                <?php else: ?>
                <div class="tw-hero__media tw-hero__media--placeholder" aria-hidden="true"></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
