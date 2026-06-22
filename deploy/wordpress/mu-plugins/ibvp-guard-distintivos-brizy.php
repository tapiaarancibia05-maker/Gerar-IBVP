<?php
/**
 * Evita que Brizy corrompa postmeta de /distintivos/ (5673) en runtime.
 * savePost() en vista pública deja brizy/compilado vacío en HostGator.
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

const IBVP_DISTINTIVOS_PAGE_ID = 5673;

add_filter(
	'update_post_metadata',
	static function ($check, $object_id, $meta_key, $meta_value) {
		if ((int) $object_id !== IBVP_DISTINTIVOS_PAGE_ID) {
			return $check;
		}
		if (defined('IBVP_ALLOW_BRIZY_5673_SAVE') && IBVP_ALLOW_BRIZY_5673_SAVE) {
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
		if ((int) $object_id !== IBVP_DISTINTIVOS_PAGE_ID) {
			return $check;
		}
		if (defined('IBVP_ALLOW_BRIZY_5673_SAVE') && IBVP_ALLOW_BRIZY_5673_SAVE) {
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
