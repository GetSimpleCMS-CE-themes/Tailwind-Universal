<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
$tw_email = trim((string) (tw_contact()['email'] ?? ''));
$tw_phone = trim((string) (tw_contact()['phone'] ?? ''));
$tw_links = tw_sidebar_links();
?>
<aside class="space-y-6">
    <?php if ($tw_links !== ''): ?>
    <div class="tw-widget">
        <h2 class="tw-widget__title"><?php echo tw_e(tw_str('sidebar', 'More pages')); ?></h2>
        <ul class="mt-3 space-y-1"><?php echo $tw_links; ?></ul>
    </div>
    <?php endif; ?>

    <?php if ($tw_email !== '' || $tw_phone !== ''): ?>
    <div class="tw-widget tw-widget--accent">
        <h2 class="tw-widget__title"><?php echo tw_e(tw_str('contact_title', 'Let us talk')); ?></h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300"><?php echo tw_e(tw_str('contact_text', 'A short message is enough.')); ?></p>
        <div class="mt-4 space-y-2">
            <?php if ($tw_email !== ''): ?>
            <a class="tw-btn tw-btn--accent w-full justify-center" href="mailto:<?php echo tw_e($tw_email); ?>"><?php echo tw_icon('mail', 'h-4 w-4'); ?><?php echo tw_e(tw_str('email_us', 'Send a message')); ?></a>
            <?php endif; ?>
            <?php if ($tw_phone !== ''): ?>
            <a class="tw-btn tw-btn--outline w-full justify-center" href="tel:<?php echo tw_e(preg_replace('/[^0-9+]/', '', $tw_phone)); ?>"><?php echo tw_icon('phone', 'h-4 w-4'); ?><?php echo tw_e($tw_phone); ?></a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</aside>
