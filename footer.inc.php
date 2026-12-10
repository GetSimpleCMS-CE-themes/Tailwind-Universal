<?php if (!defined('IN_GS')) { die('You cannot load this file directly.'); }
/**
 * TW Universal - footer, scripts and drawer helpers
 */
$tw_site_name = trim((string) tw_opt('logo_text', '')) !== '' ? (string) tw_opt('logo_text') : get_site_name(false);
$tw_note      = trim((string) tw_opt('footer_note', ''));
$tw_contact   = tw_contact();
$tw_logo      = trim((string) tw_opt('logo_image', ''));
$tw_initial   = function_exists('mb_substr') ? mb_substr($tw_site_name, 0, 1, 'UTF-8') : substr($tw_site_name, 0, 1);
$tw_links     = tw_menu_tree();
$tw_primary   = array_slice($tw_links, 0, 5);
?>
</main>

<footer class="tw-footer">
    <div class="<?php echo tw_container_class(); ?>">
        <div class="grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <a class="tw-brand" href="<?php echo tw_e(get_site_url(false)); ?>">
                    <?php if ($tw_logo !== ''): ?>
                    <img class="h-10 w-auto" src="<?php echo tw_e(tw_media_url($tw_logo)); ?>" alt="<?php echo tw_e($tw_site_name); ?>">
                    <?php else: ?>
                    <span class="tw-brand__mark" aria-hidden="true"><?php echo tw_e($tw_initial); ?></span>
                    <?php endif; ?>
                    <span class="tw-brand__name"><?php echo tw_e($tw_site_name); ?></span>
                </a>
                <?php if ($tw_note !== ''): ?>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-600 dark:text-slate-400"><?php echo tw_e($tw_note); ?></p>
                <?php endif; ?>
            </div>

            <div>
                <h2 class="tw-footer__title"><?php echo tw_e(tw_str('pages', 'Explore more')); ?></h2>
                <ul class="mt-4 space-y-2">
                    <?php foreach ($tw_primary as $tw_item): ?>
                    <li><a class="tw-footer__link" href="<?php echo tw_e($tw_item['url']); ?>"><?php echo tw_e($tw_item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h2 class="tw-footer__title"><?php echo tw_e(tw_str('contact', 'Contact')); ?></h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <?php if (!empty($tw_contact['email'])): ?>
                    <li><a class="tw-footer__link inline-flex items-center gap-2" href="mailto:<?php echo tw_e($tw_contact['email']); ?>"><?php echo tw_icon('mail', 'h-4 w-4'); ?><?php echo tw_e($tw_contact['email']); ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($tw_contact['phone'])): ?>
                    <li><a class="tw-footer__link inline-flex items-center gap-2" href="tel:<?php echo tw_e(preg_replace('/[^0-9+]/', '', $tw_contact['phone'])); ?>"><?php echo tw_icon('phone', 'h-4 w-4'); ?><?php echo tw_e($tw_contact['phone']); ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($tw_contact['address'])): ?>
                    <li class="flex items-start gap-2 text-slate-600 dark:text-slate-400"><?php echo tw_icon('pin', 'h-4 w-4 mt-0.5'); ?><span><?php echo tw_e($tw_contact['address']); ?></span></li>
                    <?php endif; ?>
                    <?php if (!empty($tw_contact['hours'])): ?>
                    <li class="flex items-start gap-2 text-slate-600 dark:text-slate-400"><?php echo tw_icon('clock', 'h-4 w-4 mt-0.5'); ?><span><?php echo tw_e($tw_contact['hours']); ?></span></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="tw-footer__bottom">
            <p>&copy; <?php echo tw_e(tw_year()); ?> <?php echo tw_e($tw_site_name); ?></p>
            <?php if (tw_opt('credits', true)): ?>
            <p class="tw-footer__credits">
                <a href="https://getsimple-ce.ovh/" target="_blank" rel="noopener">GetSimple CMS CE</a>
                <span aria-hidden="true">·</span> TW Universal theme
                <span aria-hidden="true">·</span> photos from <a href="https://www.pexels.com/" target="_blank" rel="noopener">Pexels</a>
            </p>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php if (tw_opt('back_to_top', true)): ?>
<button type="button" class="tw-top" data-tw-top aria-label="<?php echo tw_e(tw_str('back_to_top', 'Back to top')); ?>">
    <?php echo tw_icon('arrow-up', 'h-5 w-5'); ?>
</button>
<?php endif; ?>

<script src="<?php echo tw_e(tw_theme_file('js/theme.js')); ?>" defer></script>
<?php if (function_exists('exec_action')) { exec_action('theme-footer'); } ?>
<?php get_footer(); ?>
</body>
</html>
