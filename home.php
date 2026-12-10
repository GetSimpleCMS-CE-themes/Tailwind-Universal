<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - home page
 * Sections come from the 'sections' array in config.inc.php, in that order.
 */
include __DIR__ . '/header.inc.php';
tw_render_sections('default');
include __DIR__ . '/footer.inc.php';
