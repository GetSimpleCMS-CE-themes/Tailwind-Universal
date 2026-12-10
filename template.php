<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - default page
 * Article with a sidebar on the right.
 */
include __DIR__ . '/header.inc.php';
tw_part('page-head');
?>
<section class="tw-section">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div><?php tw_part('article'); ?></div>
            <?php tw_part('sidebar'); ?>
        </div>
    </div>
</section>
<?php tw_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
