<?php
require '/var/www/html/wp-load.php';

function render_page(int $page_id): string {
    $post = get_post($page_id);
    if (!$post) {
        return '';
    }
    global $wp_query, $post;
    $wp_query = new WP_Query(['page_id' => $page_id]);
    $wp_query->is_page = true;
    $wp_query->is_singular = true;
    $wp_query->queried_object = $post;
    $wp_query->queried_object_id = $page_id;
    setup_postdata($post);
    ob_start();
    echo apply_filters('the_content', $post->post_content);
    return ob_get_clean();
}

foreach ([2105 => 'sermones', 5711 => 'articulos'] as $id => $slug) {
    $html = render_page($id);
    echo "\n{$slug} filtered len=" . strlen($html) . "\n";
    echo "  items=" . substr_count($html, '<div class="brz-posts__item">') . "\n";
    echo "  lorem=" . (stripos($html, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
    echo "  no-image=" . (strpos($html, 'no-image.png') !== false ? 'yes' : 'no') . "\n";
    echo "  archive-mark=" . (strpos($html, 'data-ibvp-archive-posts-version') !== false ? 'yes' : 'no') . "\n";
}
