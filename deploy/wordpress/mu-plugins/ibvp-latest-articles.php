<?php
/**
 * Plugin Name: IBVP Latest Articles
 * Description: Muestra los 3 últimos artículos PDF en la plantilla Brizy.
 * Version: 1.1.2
 */

if (!defined('ABSPATH')) {
	exit;
}

final class IBVP_Latest_Articles {
	private const CACHE_KEY = 'ibvp_latest_articles_v3';
	private const CACHE_TTL = HOUR_IN_SECONDS;
	private const LIMIT = 3;
	private const CSS_VERSION = '1.3.7';
	private const GRID_MARKUP_VERSION = '3';
	private const PDF_DIR = '/uploads/2021/01/';

	private const PAGE_ARTICLE_ROW_IDS = [
		'j5zJTap1Y93Q', // quiénes somos
	];

	private const ARTICLE_HEADING_TEXT = 'Últimos Artículos';

	private const ARTICLE_DIVIDER_IDS = [
		'g5JfzfCjIQjx', // home
		'sZLpT1aPjmvw', // quiénes somos
		'qQ5E1NTpcpDP', // plantilla artículos B
		'x6evv3FFa5dW', // plantilla artículos A
	];

	/** Filas nativas vacías de Brizy que quedan bajo «Últimos Artículos». */
	private const NATIVE_ARTICLE_PLACEHOLDER_ROWS = [
		'aF4d9v1ftvXm',
	];

	private const FALLBACK_IMAGES = [
		'/wp-content/uploads/brizy/imgs/reunion-570x380x0x124x570x256x1781664712.jpg',
		'/wp-content/uploads/brizy/imgs/oracion-578x385x0x64x578x258x1781664695.jpg',
		'/wp-content/uploads/2020/10/valparaiso3.jpg',
	];

	public static function boot(): void {
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_assets']);
		add_filter('the_content', [self::class, 'inject_articles'], 98);
		add_filter('brizy_content', [self::class, 'inject_articles'], 98);
		add_filter('brizy_template_content_compiled', [self::class, 'inject_articles'], 98);
	}

	public static function enqueue_assets(): void {
		if (!self::should_render()) {
			return;
		}

		$base = plugin_dir_url(__FILE__) . 'ibvp-site-header/';
		wp_enqueue_style(
			'ibvp-brizy-ui',
			$base . 'ibvp-brizy-ui.css',
			[],
			self::CSS_VERSION
		);
	}

	private static function should_render(): bool {
		return is_front_page() || is_page('quienes-somos') || is_single();
	}

	public static function inject_articles(string $content): string {
		if (strpos($content, 'brz-root') === false) {
			return $content;
		}

		if (strpos($content, 'ibvp-article-grid') !== false) {
			if (self::find_verified_heading($content, self::ARTICLE_HEADING_TEXT) === null) {
				$content = self::replace_row_by_id($content, 'ibvpLatestArticles', '');
			} elseif (
				self::is_article_grid_placed_correctly($content)
				&& strpos($content, 'data-ibvp-grid-version="' . self::GRID_MARKUP_VERSION . '"') !== false
			) {
				return $content;
			} else {
				$content = self::replace_row_by_id($content, 'ibvpLatestArticles', '');
				$content = preg_replace('/<style>\\.ibvp-article-grid[^<]*<\\/style>/s', '', $content) ?? $content;
				$content = preg_replace('/<div class="ibvp-article-grid"[^>]*>.*?<\\/div>/s', '', $content) ?? $content;
			}
		}

		if (!self::has_article_heading($content)) {
			return $content;
		}

		$grid = self::render_grid();
		if ($grid === '') {
			return $content;
		}

		if (is_single()) {
			$updated = self::inject_after_divider($content, $grid);
			if ($updated !== $content) {
				return self::remove_native_article_placeholders($updated);
			}

			$updated = self::inject_grid_after_heading_row($content, $grid);
			if ($updated !== $content) {
				return self::remove_native_article_placeholders($updated);
			}

			return $content;
		}

		foreach (self::PAGE_ARTICLE_ROW_IDS as $row_id) {
			if (strpos($content, 'data-brz-custom-id="' . $row_id . '"') === false) {
				continue;
			}

			$replacement = self::row_wrapper($grid);
			$updated = self::replace_row_by_id($content, $row_id, $replacement);
			if ($updated !== $content) {
				return $updated;
			}
		}

		$updated = self::inject_after_divider($content, $grid);
		if ($updated !== $content) {
			return self::remove_native_article_placeholders($updated);
		}

		$updated = self::inject_grid_after_heading_row($content, $grid);
		if ($updated !== $content) {
			return self::remove_native_article_placeholders($updated);
		}

		return $content;
	}

	private static function remove_native_article_placeholders(string $content): string {
		foreach (self::NATIVE_ARTICLE_PLACEHOLDER_ROWS as $row_id) {
			if (strpos($content, 'data-brz-custom-id="' . $row_id . '"') === false) {
				continue;
			}

			$content = self::replace_row_by_id($content, $row_id, '');
		}

		return $content;
	}

	private static function is_article_grid_placed_correctly(string $content): bool {
		$grid_pos = strpos($content, 'ibvp-article-grid');
		if ($grid_pos === false) {
			return false;
		}

		$divider_anchor = self::find_articles_divider_anchor($content);
		if ($divider_anchor !== null) {
			if ($grid_pos < $divider_anchor) {
				return false;
			}
		} else {
			$bounds = self::find_row_bounds_for_heading($content, self::ARTICLE_HEADING_TEXT);
			if ($bounds === null || $grid_pos < $bounds['end']) {
				return false;
			}
		}

		foreach (['Reuniones', 'Ubicación'] as $label) {
			$stop_bounds = self::find_row_bounds_for_heading($content, $label);
			if ($stop_bounds !== null && $grid_pos >= $stop_bounds['start']) {
				return false;
			}
		}

		return true;
	}

	private static function find_articles_divider_anchor(string $content): ?int {
		$heading_pos = self::find_verified_heading($content, self::ARTICLE_HEADING_TEXT);
		if ($heading_pos === null) {
			return null;
		}

		$tail = substr($content, $heading_pos, 6000);
		foreach (self::ARTICLE_DIVIDER_IDS as $divider_id) {
			$pattern = '/(<div class="brz-line[^"]*" data-brz-custom-id="' . preg_quote($divider_id, '/') . '"[^>]*><hr class="brz-hr"><\/div><\/div>)/';
			if (!preg_match($pattern, $tail, $match, PREG_OFFSET_CAPTURE)) {
				continue;
			}

			return $heading_pos + $match[0][1] + strlen($match[0][0]);
		}

		return null;
	}

	private static function inject_grid_after_heading_row(string $content, string $grid): string {
		$row_id = 'ibvpLatestArticles';

		if (strpos($content, 'data-brz-custom-id="' . $row_id . '"') !== false) {
			if (self::is_article_grid_placed_correctly($content)) {
				return $content;
			}

			$content = self::replace_row_by_id($content, $row_id, '');
		}

		$row_end = self::find_row_end_for_heading($content, self::ARTICLE_HEADING_TEXT);
		if ($row_end === null) {
			return $content;
		}

		if (self::next_row_has_section_heading($content, $row_end)) {
			return substr($content, 0, $row_end) . self::row_wrapper($grid) . substr($content, $row_end);
		}

		return self::replace_or_insert_row($content, $row_end, $grid);
	}

	private static function replace_or_insert_row(string $content, int $row_end, string $grid): string {
		$tail = substr($content, $row_end);
		if (!preg_match('/<div class="brz-row__container[^"]*" data-brz-custom-id="([^"]+)"/', $tail, $match)) {
			return substr($content, 0, $row_end) . self::row_wrapper($grid) . substr($content, $row_end);
		}

		$next_id = $match[1];
		if (in_array($next_id, ['ibvpYoutubeSermons', 'ibvpLatestArticles'], true)) {
			return substr($content, 0, $row_end) . self::row_wrapper($grid) . substr($content, $row_end);
		}

		return self::replace_row_by_id($content, $next_id, self::row_wrapper($grid), $row_end);
	}

	private static function is_grid_after_heading_row(string $content, string $heading_text, string $grid_marker, array $stop_headings): bool {
		$grid_pos = strpos($content, $grid_marker);
		if ($grid_pos === false) {
			return false;
		}

		$bounds = self::find_row_bounds_for_heading($content, $heading_text);
		if ($bounds === null || $grid_pos < $bounds['end']) {
			return false;
		}

		foreach ($stop_headings as $label) {
			$stop_bounds = self::find_row_bounds_for_heading($content, $label);
			if ($stop_bounds !== null && $grid_pos >= $stop_bounds['start']) {
				return false;
			}
		}

		return true;
	}

	private static function find_row_bounds_for_heading(string $content, string $heading_text): ?array {
		$heading_pos = self::find_verified_heading($content, $heading_text);
		if ($heading_pos === null) {
			return null;
		}

		$before = substr($content, 0, $heading_pos);
		if (!preg_match_all('/<div class="brz-row__container/', $before, $matches, PREG_OFFSET_CAPTURE)) {
			return null;
		}

		for ($i = count($matches[0]) - 1; $i >= 0; $i--) {
			$row_start = $matches[0][$i][1];
			$row_end = self::find_div_close($content, $row_start);
			if ($row_end !== null && $heading_pos < $row_end) {
				return [
					'start' => $row_start,
					'end' => $row_end,
				];
			}
		}

		return null;
	}

	private static function find_row_end_for_heading(string $content, string $heading_text): ?int {
		$bounds = self::find_row_bounds_for_heading($content, $heading_text);

		return $bounds['end'] ?? null;
	}

	private static function next_row_has_section_heading(string $content, int $after_pos): bool {
		$tail = substr($content, $after_pos, 6000);
		if (!preg_match('/<div class="brz-row__container[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>/', $tail, $match, PREG_OFFSET_CAPTURE)) {
			return false;
		}

		$row_start = $after_pos + $match[0][1];
		$row_end = self::find_div_close($content, $row_start);
		if ($row_end === null) {
			return false;
		}

		$row_html = substr($content, $row_start, $row_end - $row_start);
		$pattern = '/<div class="brz-rich-text[^"]*"[^>]*>\s*<div data-brz-translate-text="1">(.*?)<\/div>/si';
		if (!preg_match_all($pattern, $row_html, $matches)) {
			return false;
		}

		$section_headings = [
			'Últimos Sermones',
			'Últimos Artículos',
			'Otras Declaraciones',
			'Otros Distintivos',
			'Reuniones',
			'Ubicación',
		];

		foreach ($matches[1] as $inner) {
			$plain = self::normalize_label($inner);
			foreach ($section_headings as $heading) {
				if (mb_strtolower($plain) === mb_strtolower($heading)) {
					return true;
				}
			}
		}

		return false;
	}

	private static function normalize_label(string $text): string {
		$text = html_entity_decode(wp_strip_all_tags($text), ENT_QUOTES, 'UTF-8');
		$text = preg_replace('/\s+/u', ' ', $text) ?? $text;

		return trim($text);
	}

	private static function find_verified_heading(string $content, string $label): ?int {
		$pattern = '/<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1">(.*?)<\/div>\s*<\/div>/si';
		if (!preg_match_all($pattern, $content, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
			return null;
		}

		$label_key = mb_strtolower(self::normalize_label($label));
		foreach ($matches as $match) {
			$plain = mb_strtolower(self::normalize_label($match[2][0]));
			if ($plain === '' || $plain !== $label_key) {
				continue;
			}

			return $match[0][1];
		}

		return null;
	}

	private static function has_article_heading(string $content): bool {
		return self::find_verified_heading($content, self::ARTICLE_HEADING_TEXT) !== null;
	}

	/**
	 * @return list<WP_Post>
	 */
	private static function fetch_posts(): array {
		$cached = get_transient(self::CACHE_KEY);
		if (is_array($cached) && $cached !== []) {
			return $cached;
		}

		$query_args = [
			'post_type' => 'post',
			'post_status' => 'publish',
			'posts_per_page' => self::LIMIT,
			'orderby' => 'date',
			'order' => 'DESC',
			'ignore_sticky_posts' => true,
			'tax_query' => [
				[
					'taxonomy' => 'category',
					'field' => 'slug',
					'terms' => ['distintivo', 'declaracion-doctrinal', 'articulo'],
					'operator' => 'IN',
				],
			],
		];

		$posts = get_posts($query_args);
		if ($posts === []) {
			return [];
		}

		set_transient(self::CACHE_KEY, $posts, self::CACHE_TTL);

		return $posts;
	}

	private static function render_grid(): string {
		$posts = self::fetch_posts();
		if ($posts === []) {
			return '';
		}

		$cards = '';

		foreach ($posts as $index => $post) {
			$cards .= self::render_card($post, $index);
		}

		return '<style>'
			. '.ibvp-article-grid .ibvp-article-card{overflow:visible}'
			. '.ibvp-article-grid .ibvp-article-card__link{display:block!important;height:auto!important;flex:none!important}'
			. '.ibvp-article-grid .ibvp-article-card__date,.ibvp-article-grid .ibvp-article-card__excerpt{display:block!important}'
			. '</style>'
			. '<div class="ibvp-article-grid" data-ibvp-source="latest-pdf-posts" data-ibvp-grid-version="' . self::GRID_MARKUP_VERSION . '">' . $cards . '</div>';
	}

	private static function render_card(WP_Post $post, int $index): string {
		$title = get_the_title($post);
		$url = get_permalink($post);
		$date = self::format_date($post->post_date);
		$excerpt = self::excerpt_for_post($post);
		$image = self::image_for_post($post, $index);

		return '<article class="ibvp-article-card">'
			. '<a class="ibvp-article-card__link" href="' . esc_url($url) . '" aria-label="' . esc_attr($title) . '">'
			. '<div class="ibvp-article-card__media">'
			. '<img class="ibvp-article-card__thumb" src="' . esc_url($image) . '" alt="" loading="lazy" decoding="async">'
			. '<div class="ibvp-article-card__overlay">'
			. '<h3 class="ibvp-article-card__title">' . esc_html($title) . '</h3>'
			. '</div>'
			. '</div>'
			. '</a>'
			. '<div class="ibvp-article-card__date">' . esc_html($date) . '</div>'
			. '<div class="ibvp-article-card__excerpt">' . esc_html($excerpt) . '</div>'
			. '</article>';
	}

	private static function excerpt_for_post(WP_Post $post): string {
		$raw = $post->post_excerpt !== '' ? $post->post_excerpt : $post->post_content;
		$text = wp_strip_all_tags($raw);
		$text = preg_replace('/\s+/', ' ', $text) ?? '';
		$text = trim($text);

		if ($text === '') {
			return 'Documento PDF disponible para su lectura.';
		}

		return wp_html_excerpt($text, 170, ' [...]');
	}

	private static function image_for_post(WP_Post $post, int $index): string {
		$thumb = get_the_post_thumbnail_url($post, 'medium_large');
		if (is_string($thumb) && $thumb !== '') {
			return $thumb;
		}

		$fallback = self::FALLBACK_IMAGES[$index % count(self::FALLBACK_IMAGES)];
		$file = ABSPATH . ltrim($fallback, '/');
		if (is_readable($file)) {
			return home_url($fallback);
		}

		return home_url(self::FALLBACK_IMAGES[0]);
	}

	private static function format_date(string $mysql_date): string {
		$timestamp = strtotime($mysql_date);
		if ($timestamp === false) {
			return '';
		}

		return date_i18n('j \d\e F Y', $timestamp);
	}

	private static function row_wrapper(string $grid): string {
		return '<div class="brz-row__container brz-css-d-row-row" data-brz-custom-id="ibvpLatestArticles">'
			. '<div class="brz-row brz-css-d-row-container">'
			. '<div class="brz-columns brz-css-d-column-column" data-brz-custom-id="ibvpLatestArticlesCol">'
			. '<div class="brz-column__items brz-css-d-column-bg">'
			. '<div class="brz-css-d-wrapper brz-wrapper">'
			. $grid
			. '</div></div></div></div></div>';
	}

	private static function inject_after_divider(string $content, string $grid): string {
		foreach (self::ARTICLE_DIVIDER_IDS as $divider_id) {
			if (strpos($content, 'data-brz-custom-id="' . $divider_id . '"') === false) {
				continue;
			}

			$pattern = '/(<div class="brz-line[^"]*" data-brz-custom-id="' . preg_quote($divider_id, '/') . '"[^>]*><hr class="brz-hr"><\/div><\/div>)/';
			$replacement = '$1' . self::row_wrapper($grid);
			$updated = preg_replace($pattern, $replacement, $content, 1);

			if (is_string($updated) && $updated !== $content) {
				return $updated;
			}
		}

		return $content;
	}

	private static function replace_row_by_id(string $content, string $row_id, string $replacement, int $search_from = 0): string {
		$needle = 'data-brz-custom-id="' . $row_id . '"';
		$pos = strpos($content, $needle, $search_from);
		if ($pos === false) {
			return $content;
		}

		$before = substr($content, 0, $pos);
		$start = strrpos($before, '<div class="brz-row__container');
		if ($start === false) {
			return $content;
		}

		$end = self::find_div_close($content, $start);
		if ($end === null) {
			return $content;
		}

		return substr($content, 0, $start) . $replacement . substr($content, $end);
	}

	private static function find_div_close(string $html, int $start): ?int {
		$depth = 0;
		$len = strlen($html);

		for ($i = $start; $i < $len; $i++) {
			if (substr($html, $i, 4) === '<div') {
				$depth++;
				continue;
			}

			if (substr($html, $i, 6) === '</div>') {
				$depth--;
				if ($depth === 0) {
					return $i + 6;
				}
			}
		}

		return null;
	}
}

IBVP_Latest_Articles::boot();
