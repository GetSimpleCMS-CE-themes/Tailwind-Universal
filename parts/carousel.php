<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_variant  = isset($section['variant']) ? (string) $section['variant'] : 'slide';
$tw_variant  = in_array($tw_variant, ['slide', 'fade', 'cards', 'thumbs'], true) ? $tw_variant : 'slide';
$tw_slides   = isset($section['slides']) && is_array($section['slides']) ? $section['slides'] : [];
$tw_title    = trim((string) ($section['title'] ?? ''));
$tw_lead     = trim((string) ($section['lead'] ?? ''));
$tw_autoplay = !empty($section['autoplay']) ? '1' : '0';
$tw_interval = isset($section['interval']) ? (int) $section['interval'] : 6000;
$tw_arrows   = !isset($section['arrows']) || !empty($section['arrows']);
$tw_dots     = !isset($section['dots']) || !empty($section['dots']);
$tw_height   = isset($section['height']) ? (string) $section['height'] : 'lg';
$tw_height   = in_array($tw_height, ['md', 'lg', 'screen'], true) ? $tw_height : 'lg';
if (!$tw_slides) {
    return;
}
$tw_id = 'tw-carousel-' . substr(md5(serialize($tw_slides) . $tw_variant), 0, 6);
?>
<section class="tw-section tw-section--carousel<?php echo $tw_height === 'screen' ? ' tw-section--flush' : ''; ?>" id="carousel">
    <div class="<?php echo tw_container_class(); ?>">
        <?php if ($tw_title !== '' || $tw_lead !== ''): ?>
        <div class="tw-section__head">
            <?php if ($tw_title !== ''): ?><h2 class="tw-section__title"><?php echo tw_e($tw_title); ?></h2><?php endif; ?>
            <?php if ($tw_lead !== ''): ?><p class="tw-section__lead"><?php echo tw_e($tw_lead); ?></p><?php endif; ?>
        </div>
        <?php endif; ?>

        <div id="<?php echo tw_e($tw_id); ?>" class="tw-carousel tw-carousel--<?php echo tw_e($tw_variant); ?> tw-carousel--h-<?php echo tw_e($tw_height); ?>"
             data-tw-carousel data-variant="<?php echo tw_e($tw_variant); ?>"
             data-autoplay="<?php echo tw_e($tw_autoplay); ?>" data-interval="<?php echo (int) $tw_interval; ?>"
             role="region" aria-roledescription="carousel" aria-label="<?php echo tw_e($tw_title !== '' ? $tw_title : tw_str('slides', 'Slides')); ?>">

            <div class="tw-carousel__viewport" data-tw-viewport>
                <div class="tw-carousel__track" data-tw-track>
                    <?php foreach ($tw_slides as $index => $slide): ?>
                    <?php
                        $image = trim((string) ($slide['image'] ?? ''));
                        $eyebrow = trim((string) ($slide['eyebrow'] ?? ''));
                        $heading = trim((string) ($slide['title'] ?? ''));
                        $text = trim((string) ($slide['text'] ?? ''));
                        $label = trim((string) ($slide['label'] ?? ''));
                        $url = trim((string) ($slide['url'] ?? ''));
                        $isActive = $index === 0;
                    ?>
                    <figure class="tw-carousel__slide<?php echo $isActive ? ' is-active' : ''; ?>" data-tw-slide <?php echo $isActive ? '' : 'aria-hidden="true"'; ?>
                            role="group" aria-roledescription="<?php echo tw_e(tw_str('slide', 'Slide')); ?>" aria-label="<?php echo (int) ($index + 1); ?> / <?php echo count($tw_slides); ?>">
                        <?php if ($image !== ''): ?>
                        <img class="tw-carousel__img" src="<?php echo tw_e(tw_media_url($image)); ?>" alt="" width="1600" height="900" <?php echo $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                        <?php endif; ?>
                        <?php if ($heading !== '' || $text !== '' || $eyebrow !== ''): ?>
                        <figcaption class="tw-carousel__caption">
                            <?php if ($eyebrow !== ''): ?><p class="tw-eyebrow tw-eyebrow--light"><?php echo tw_e($eyebrow); ?></p><?php endif; ?>
                            <?php if ($heading !== ''): ?><h3 class="tw-carousel__title"><?php echo tw_e($heading); ?></h3><?php endif; ?>
                            <?php if ($text !== ''): ?><p class="tw-carousel__text"><?php echo tw_e($text); ?></p><?php endif; ?>
                            <?php if ($label !== ''): ?>
                            <a class="tw-btn tw-btn--light mt-5" href="<?php echo tw_e(tw_link_url($url)); ?>"><?php echo tw_e($label); ?><?php echo tw_icon('arrow-right', 'h-4 w-4'); ?></a>
                            <?php endif; ?>
                        </figcaption>
                        <?php endif; ?>
                    </figure>
                    <?php endforeach; ?>
                </div>
                <?php if ($tw_arrows): ?>
            <div class="tw-carousel__nav">
                <button type="button" class="tw-carousel__arrow" data-tw-prev aria-label="<?php echo tw_e(tw_str('previous', 'Previous slide')); ?>">
                    <?php echo tw_icon('arrow-left', 'h-5 w-5'); ?>
                </button>
                <button type="button" class="tw-carousel__arrow" data-tw-next aria-label="<?php echo tw_e(tw_str('next', 'Next slide')); ?>">
                    <?php echo tw_icon('arrow-right', 'h-5 w-5'); ?>
                </button>
            </div>
            <?php endif; ?>
            </div>

            <?php if ($tw_variant === 'thumbs'): ?>
            <div class="tw-carousel__thumbs" data-tw-thumbs>
                <?php foreach ($tw_slides as $index => $slide): ?>
                <?php $thumb = trim((string) ($slide['image'] ?? '')); ?>
                <button type="button" class="tw-carousel__thumb<?php echo $index === 0 ? ' is-active' : ''; ?>" data-tw-thumb="<?php echo (int) $index; ?>"
                        aria-label="<?php echo tw_e(trim((string) ($slide['title'] ?? '')) !== '' ? (string) $slide['title'] : tw_str('slide', 'Slide') . ' ' . ($index + 1)); ?>">
                    <?php if ($thumb !== ''): ?><img src="<?php echo tw_e(tw_media_url($thumb)); ?>" alt="" width="320" height="180" loading="lazy"><?php endif; ?>
                </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($tw_dots): ?>
            <div class="tw-carousel__dots" data-tw-dots role="tablist" aria-label="<?php echo tw_e(tw_str('slides', 'Slides')); ?>"></div>
            <?php endif; ?>
        </div>
    </div>
</section>
