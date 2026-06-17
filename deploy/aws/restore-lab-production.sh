#!/bin/bash
sudo mysql gerar_wp <<'SQL'
UPDATE ibv_options SET option_value='nivaro' WHERE option_name IN ('template','stylesheet');
UPDATE ibv_options SET option_value='a:9:{i:0;s:23:"brizy-pro/brizy-pro.php";i:1;s:15:"brizy/brizy.php";i:2;s:33:"classic-editor/classic-editor.php";i:3;s:33:"defender-security/wp-defender.php";i:4;s:33:"duplicate-post/duplicate-post.php";i:5;s:23:"loco-translate/loco.php";i:6;s:43:"shortcodes-ultimate/shortcodes-ultimate.php";i:7;s:23:"wordfence/wordfence.php";i:8;s:24:"wordpress-seo/wp-seo.php";}' WHERE option_name='active_plugins';
SQL
for p in / /quienes-somos/; do echo -n "$p "; curl -sL -o /dev/null -w "%{http_code}:%{size_download}\n" "http://127.0.0.1$p"; done
ls /var/www/html/wp-content/themes/nivaro/style.css 2>/dev/null && echo nivaro-ok
ls /var/www/html/wp-content/plugins/brizy-pro/brizy-pro.php 2>/dev/null && echo brizy-pro-ok
