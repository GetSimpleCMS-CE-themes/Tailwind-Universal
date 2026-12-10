<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_lead = isset($tw_head_lead) ? trim((string) $tw_head_lead) : '';
?>
<section class="tw-page-head">
    <div class="<?php echo tw_container_class(); ?>">
        <?php echo tw_breadcrumbs(); ?>
        <h1 class="tw-page-head__title"><?php get_page_clean_title(); ?></h1>
        <?php if ($tw_lead !== ''): ?>
        <p class="tw-page-head__lead"><?php echo tw_e($tw_lead); ?></p>
        <?php endif; ?>
    </div>
</section>
