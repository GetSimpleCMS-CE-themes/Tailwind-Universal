<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - narrow, centred reading page.
 */
include __DIR__ . '/header.inc.php';
tw_part('page-head', ['tw_head_lead' => '']);
?>
<section class="tw-section">
    <div class="mx-auto w-full max-w-3xl px-5 sm:px-8">
        <?php tw_part('article'); ?>
    </div>
</section>
<?php tw_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
