<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - full width page: galleries, tables, maps, embeds.
 */
include __DIR__ . '/header.inc.php';
tw_part('page-head');
?>
<section class="tw-section">
    <div class="<?php echo tw_container_class(); ?>">
        <?php tw_part('article'); ?>
    </div>
</section>
<?php tw_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
