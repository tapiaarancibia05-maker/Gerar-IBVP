SELECT post_status, COUNT(*) AS n FROM ibv_posts WHERE post_type='page' GROUP BY post_status ORDER BY post_status;
SELECT '---LIST---';
SELECT ID, post_name, post_title, post_status FROM ibv_posts WHERE post_type='page' ORDER BY ID;
SELECT '---FRONT---';
SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('show_on_front','page_on_front','page_for_posts');
