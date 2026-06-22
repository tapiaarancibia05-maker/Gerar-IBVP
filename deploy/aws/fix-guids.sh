#!/bin/bash
OLD="3.236.144.229"
NEW="98.93.93.128"
NEW_URL="http://${NEW}"
sudo mysql gerar_wp -e "UPDATE ibv_posts SET guid = REPLACE(guid, 'http://${OLD}', '${NEW_URL}') WHERE guid LIKE '%${OLD}%';"
sudo mysql gerar_wp -e "UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://${OLD}', '${NEW_URL}') WHERE post_content LIKE '%${OLD}%';"
REMAIN=$(sudo mysql gerar_wp -N -e "SELECT COUNT(*) FROM ibv_options WHERE option_value LIKE '%${OLD}%';")
REMAIN2=$(sudo mysql gerar_wp -N -e "SELECT COUNT(*) FROM ibv_posts WHERE post_content LIKE '%${OLD}%' OR guid LIKE '%${OLD}%';")
echo "options_remaining=$REMAIN posts_remaining=$REMAIN2"
