<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - article with a sidebar on the left.
 */
include __DIR__ . '/header.inc.php';
tw_part('page-head');
?>
<section class="tw-section">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="grid gap-10 lg:grid-cols-[20rem_minmax(0,1fr)]">
            <?php tw_part('sidebar'); ?>
            <div><?php tw_part('article'); ?></div>
        </div>
    </div>
</section>
<?php tw_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
