<?php
require '/var/www/html/wp-load.php';

function brizy_json($page_id) {
    global $wpdb;
    $raw = $wpdb->get_var($wpdb->prepare(
        "SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id=%d AND meta_key='brizy' LIMIT 1",
        $page_id
    ));
    if (!is_string($raw) || $raw === '') {
        return null;
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : null;
}

function walk($node, callable $cb) {
    if (!is_array($node)) return;
    $cb($node);
    foreach (['items', 'value'] as $k) {
        if (!isset($node[$k]) || !is_array($node[$k])) continue;
        if ($k === 'items') {
            foreach ($node[$k] as $child) walk($child, $cb);
        } else {
            if (isset($node[$k]['items']) && is_array($node[$k]['items'])) {
                foreach ($node[$k]['items'] as $child) walk($child, $cb);
            } else {
                walk($node[$k], $cb);
            }
        }
    }
}

foreach ([2105 => 'sermones', 5711 => 'articulos'] as $id => $slug) {
    echo "\n=== $slug ($id) ===\n";
    $data = brizy_json($id);
    if (!$data) { echo "no json\n"; continue; }
    walk($data, function ($node) use ($slug) {
        $uid = $node['value']['_id'] ?? $node['_id'] ?? '';
        $type = $node['type'] ?? ($node['value']['type'] ?? '');
        $text = '';
        if (isset($node['value']['items'][0]['value']['text'])) {
            $text = (string) $node['value']['items'][0]['value']['text'];
        }
        if (stripos($text, 'lorem ipsum') !== false) {
            echo "LOREM uid=$uid text=" . substr(wp_strip_all_tags($text), 0, 60) . "\n";
        }
        if ($type === 'Posts' || stripos((string) $type, 'post') !== false && isset($node['value']['items'])) {
            // posts element
        }
        if (($node['type'] ?? '') === 'Posts' || ($node['value']['type'] ?? '') === 'posts') {
            echo "POSTS uid=$uid\n";
            $v = $node['value'] ?? [];
            if (isset($v['items'][0]['value'])) {
                $cfg = $v['items'][0]['value'];
                echo "  query keys: " . implode(',', array_keys($cfg)) . "\n";
                foreach (['category', 'tag', 'postType', 'orderBy'] as $qk) {
                    if (isset($cfg[$qk])) echo "  $qk=" . json_encode($cfg[$qk]) . "\n";
                }
            }
        }
    });
}

// categories in WP
echo "\n=== categories ===\n";
$terms = get_terms(['taxonomy' => 'category', 'hide_empty' => false]);
foreach ($terms as $t) {
    echo "{$t->slug} ({$t->name}) count={$t->count}\n";
}
