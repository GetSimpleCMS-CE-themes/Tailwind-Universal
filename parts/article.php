<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
global $content;
$tw_raw = (string) $content;
$tw_has = trim(strip_tags($tw_raw)) !== ''
    || stripos($tw_raw, '<img') !== false
    || stripos($tw_raw, '<iframe') !== false
    || stripos($tw_raw, '<video') !== false;
?>
<article class="tw-prose">
    <?php if ($tw_has): ?>
        <?php get_page_content(); ?>
    <?php else: ?>
        <p class="tw-empty"><?php echo tw_e(tw_str('empty', 'This page has no content yet. Add it in the GetSimple admin.')); ?></p>
    <?php endif; ?>
</article>
