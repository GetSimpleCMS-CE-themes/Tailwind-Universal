<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - contact page: details, content and an optional map.
 */
$tw_contact = tw_contact();
$tw_email = trim((string) ($tw_contact['email'] ?? ''));
$tw_phone = trim((string) ($tw_contact['phone'] ?? ''));
$tw_address = trim((string) ($tw_contact['address'] ?? ''));
$tw_hours = trim((string) ($tw_contact['hours'] ?? ''));
$tw_map = trim((string) ($tw_contact['map_url'] ?? ''));
$tw_has_details = ($tw_email !== '' || $tw_phone !== '' || $tw_address !== '' || $tw_hours !== '');
include __DIR__ . '/header.inc.php';
tw_part('page-head');
?>
<section class="tw-section">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="grid gap-10<?php echo $tw_has_details ? ' lg:grid-cols-[minmax(0,1fr)_22rem]' : ''; ?>">
            <div><?php tw_part('article'); ?></div>
            <?php if ($tw_has_details): ?>
            <aside class="space-y-3">
                <?php if ($tw_email !== ''): ?>
                <a class="tw-card tw-contact-card" href="mailto:<?php echo tw_e($tw_email); ?>">
                    <span class="tw-contact-card__icon"><?php echo tw_icon('mail', 'h-5 w-5'); ?></span>
                    <span><span class="tw-contact-card__label"><?php echo tw_e(tw_str('email', 'Email')); ?></span><span class="tw-contact-card__value"><?php echo tw_e($tw_email); ?></span></span>
                </a>
                <?php endif; ?>
                <?php if ($tw_phone !== ''): ?>
                <a class="tw-card tw-contact-card" href="tel:<?php echo tw_e(preg_replace('/[^0-9+]/', '', $tw_phone)); ?>">
                    <span class="tw-contact-card__icon"><?php echo tw_icon('phone', 'h-5 w-5'); ?></span>
                    <span><span class="tw-contact-card__label"><?php echo tw_e(tw_str('phone', 'Phone')); ?></span><span class="tw-contact-card__value"><?php echo tw_e($tw_phone); ?></span></span>
                </a>
                <?php endif; ?>
                <?php if ($tw_address !== ''): ?>
                <div class="tw-card tw-contact-card">
                    <span class="tw-contact-card__icon"><?php echo tw_icon('pin', 'h-5 w-5'); ?></span>
                    <span><span class="tw-contact-card__label"><?php echo tw_e(tw_str('address', 'Address')); ?></span><span class="tw-contact-card__value"><?php echo tw_e($tw_address); ?></span></span>
                </div>
                <?php endif; ?>
                <?php if ($tw_hours !== ''): ?>
                <div class="tw-card tw-contact-card">
                    <span class="tw-contact-card__icon"><?php echo tw_icon('clock', 'h-5 w-5'); ?></span>
                    <span><span class="tw-contact-card__label"><?php echo tw_e(tw_str('hours', 'Hours')); ?></span><span class="tw-contact-card__value"><?php echo tw_e($tw_hours); ?></span></span>
                </div>
                <?php endif; ?>
            </aside>
            <?php endif; ?>
        </div>

        <?php if ($tw_map !== ''): ?>
        <div class="mt-10 overflow-hidden rounded-[var(--radius)] border border-slate-200 dark:border-slate-800">
            <iframe class="h-[420px] w-full" src="<?php echo tw_e($tw_map); ?>" title="<?php echo tw_e(tw_str('map', 'Map')); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php tw_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
