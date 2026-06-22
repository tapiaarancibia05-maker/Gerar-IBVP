<?php
/**
 * Configura home como página Brizy 9 (igual lab) — one-shot web.
 */
declare(strict_types=1);

const IBVP_HOME_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');

if (($_GET['k'] ?? '') !== IBVP_HOME_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';

update_option('show_on_front', 'page');
update_option('page_on_front', 9);
update_post_meta(9, '_wp_page_template', 'brizy-blank-template.php');

echo 'show_on_front=' . get_option('show_on_front') . "\n";
echo 'page_on_front=' . get_option('page_on_front') . "\n";
echo 'home_template=' . get_page_template_slug(9) . "\n";

@unlink(__FILE__);
echo "done\n";
