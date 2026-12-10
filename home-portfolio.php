<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * TW Universal - portfolio home page
 * Short intro, a two column work grid, then features and testimonials.
 */
include __DIR__ . '/header.inc.php';
tw_render_sections('portfolio');
include __DIR__ . '/footer.inc.php';
