#!/bin/bash
ID=7930
echo "=== before (snippet) ==="
sudo mysql gerar_wp -N -e "SELECT post_content FROM ibv_posts WHERE ID=$ID;" | tr ',' '\n' | grep -i -E 'quien|creemos|url' | head -20

sudo mysql gerar_wp <<'SQL'
UPDATE ibv_posts
SET post_content = REPLACE(post_content, '"url":"#","label":"¿Quienes Somos?"', '"url":"http://98.81.14.242/quienes-somos/","label":"¿Quienes Somos?"')
WHERE ID IN (7922, 7930);

UPDATE ibv_posts
SET post_content = REPLACE(post_content, '"url":"#","label":"¿En Que Creemos?"', '"url":"http://98.81.14.242/distintivos/","label":"¿En Que Creemos?"')
WHERE ID IN (7922, 7930);

UPDATE ibv_posts
SET post_content = REPLACE(post_content, '"url":"#","label":"¿Quienes Somos?"', '"url":"/quienes-somos/","label":"¿Quienes Somos?"')
WHERE post_content LIKE '%Quienes Somos%' AND post_content LIKE '%"url":"#"%';

UPDATE ibv_posts
SET post_content = REPLACE(post_content, '"url":"#","label":"¿En Que Creemos?"', '"url":"/distintivos/","label":"¿En Que Creemos?"')
WHERE post_content LIKE '%En Que Creemos%' AND post_content LIKE '%"url":"#"%';
SQL

echo "=== after (snippet) ==="
sudo mysql gerar_wp -N -e "SELECT post_content FROM ibv_posts WHERE ID=$ID;" | tr ',' '\n' | grep -i -E 'quien|creemos|url' | head -20
