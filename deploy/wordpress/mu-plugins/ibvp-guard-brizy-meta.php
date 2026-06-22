<?php
/**
 * Evita que Brizy corrompa postmeta en runtime (HostGator).
 * Permite escritura solo cuando IBVP_ALLOW_BRIZY_META_SAVE está definido.
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

const IBVP_GUARDED_BRIZY_PAGE_IDS = [9, 4068, 5673, 2105, 5711];

add_filter(
	'update_post_metadata',
	static function ($check, $object_id, $meta_key, $meta_value) {
		if (!in_array((int) $object_id, IBVP_GUARDED_BRIZY_PAGE_IDS, true)) {
			return $check;
		}
		if (defined('IBVP_ALLOW_BRIZY_META_SAVE') && IBVP_ALLOW_BRIZY_META_SAVE) {
			return $check;
		}
		if (!is_string($meta_key) || !str_starts_with($meta_key, 'brizy')) {
			return $check;
		}
		return false;
	},
	10,
	4
);

add_filter(
	'delete_post_metadata',
	static function ($check, $object_id, $meta_key) {
		if (!in_array((int) $object_id, IBVP_GUARDED_BRIZY_PAGE_IDS, true)) {
			return $check;
		}
		if (defined('IBVP_ALLOW_BRIZY_META_SAVE') && IBVP_ALLOW_BRIZY_META_SAVE) {
			return $check;
		}
		if (!is_string($meta_key) || !str_starts_with($meta_key, 'brizy')) {
			return $check;
		}
		return false;
	},
	10,
	3
);
