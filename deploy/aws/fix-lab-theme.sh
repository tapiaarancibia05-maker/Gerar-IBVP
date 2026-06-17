#!/bin/bash
sudo mysql gerar_wp <<'SQL'
UPDATE ibv_options SET option_value='twentytwentyfour' WHERE option_name IN ('template','stylesheet');
SQL
curl -sL http://127.0.0.1/ | wc -c
