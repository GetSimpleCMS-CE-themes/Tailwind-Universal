<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - carousel showcase home page
 * Full height carousel first, then a shorter page with highlights and work.
 */
include __DIR__ . '/header.inc.php';
tw_render_sections('showcase');
include __DIR__ . '/footer.inc.php';
