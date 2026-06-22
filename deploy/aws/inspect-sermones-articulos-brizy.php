<?php
require '/var/www/html/wp-load.php';

foreach (['sermones', 'articulos'] as $slug) {
    $page = get_page_by_path($slug);
    if (!$page) {
        echo "missing $slug\n";
        continue;
    }
    echo "\n=== {$slug} ID {$page->ID} ===\n";
    $meta = get_post_meta($page->ID, 'brizy', true);
    if (!is_string($meta)) {
        echo "no brizy meta\n";
        continue;
    }
    $data = json_decode($meta, true);
    if (!is_array($data)) {
        echo "bad json\n";
        continue;
    }

    $walker = function ($node, $path = '') use (&$walker, $slug) {
        if (!is_array($node)) {
            return;
        }
        $uid = $node['value']['_id'] ?? $node['_id'] ?? '';
        $type = $node['type'] ?? '';
        $text = '';
        if (isset($node['value']['items'][0]['value']['text'])) {
            $text = $node['value']['items'][0]['value']['text'];
        } elseif (isset($node['value']['text'])) {
            $text = $node['value']['text'];
        }
        if (is_string($text) && (stripos($text, 'lorem ipsum') !== false || stripos($text, 'sed ut perspiciatis') !== false)) {
            echo "LOREM uid={$uid} type={$type} text=" . substr(wp_strip_all_tags($text), 0, 80) . "\n";
        }
        if ($type === 'Posts' || ($node['value']['type'] ?? '') === 'posts') {
            echo "POSTS uid={$uid}\n";
            $v = $node['value'] ?? [];
            echo "  keys: " . implode(',', array_keys($v)) . "\n";
        }
        foreach (['items', 'value'] as $key) {
            if (!isset($node[$key])) {
                continue;
            }
            if ($key === 'items' && is_array($node[$key])) {
                foreach ($node[$key] as $child) {
                    $walker($child, $path . '/' . $type);
                }
            } elseif ($key === 'value' && is_array($node[$key])) {
                if (isset($node[$key]['items']) && is_array($node[$key]['items'])) {
                    foreach ($node[$key]['items'] as $child) {
                        $walker($child, $path . '/' . $type);
                    }
                } else {
                    $walker($node[$key], $path . '/' . $type);
                }
            }
        }
    };

    if (isset($data['items'])) {
        foreach ($data['items'] as $item) {
            $walker($item);
        }
    }
}
