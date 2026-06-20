<?php
/**
 * Plugin Name: IBVP YouTube Sermons
 * Description: Muestra los 3 últimos sermones del canal de YouTube en la plantilla Brizy.
 * Version: 1.1.1
 */

if (!defined('ABSPATH')) {
	exit;
}

final class IBVP_YouTube_Sermons {
	private const CHANNEL_ID = 'UCeqtzosFV3ewdkdukzTZ_vg';
	private const CACHE_KEY = 'ibvp_youtube_sermons_v4';
	private const CACHE_TTL = 6 * HOUR_IN_SECONDS;
	private const LIMIT = 3;
	private const FEED_LIMIT = 15;
	private const ARCHIVE_LIMIT = 12;
	private const CSS_VERSION = '1.3.4';

	/** Filas en páginas fijas (home / quiénes somos). */
	private const PAGE_SERMON_ROW_IDS = [
		'jMT1DP7qw_sA', // home
		'pafHkOcFqw8l', // quiénes somos
	];

	private const SERMON_HEADING_TEXT = 'Últimos Sermones';

	public static function boot(): void {
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_assets']);
		add_filter('the_content', [self::class, 'inject_sermons'], 96);
		add_filter('brizy_content', [self::class, 'inject_sermons'], 96);
		add_filter('brizy_template_content_compiled', [self::class, 'inject_sermons'], 96);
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
		return is_front_page() || is_page(['quienes-somos', 'sermones']) || is_single();
	}

	public static function inject_sermons(string $content): string {
		if (strpos($content, 'brz-root') === false) {
			return $content;
		}

		if (is_page('sermones')) {
			return self::inject_sermons_archive($content);
		}

		if (strpos($content, 'ibvp-sermon-grid') !== false) {
			if (self::find_verified_heading($content, self::SERMON_HEADING_TEXT) === null) {
				$content = self::replace_row_by_id($content, 'ibvpYoutubeSermons', '');
			} elseif (self::is_sermon_grid_placed_correctly($content)) {
				return $content;
			} else {
				$content = self::replace_row_by_id($content, 'ibvpYoutubeSermons', '');
			}
		}

		if (!self::has_sermon_heading($content)) {
			return $content;
		}

		$grid = self::render_grid();
		if ($grid === '') {
			return $content;
		}

		if (is_single()) {
			return self::inject_grid_after_heading_row($content, self::SERMON_HEADING_TEXT, $grid, 'ibvpYoutubeSermons');
		}

		foreach (self::PAGE_SERMON_ROW_IDS as $row_id) {
			if (strpos($content, 'data-brz-custom-id="' . $row_id . '"') === false) {
				continue;
			}

			$replacement = self::row_wrapper($grid);
			$updated = self::replace_row_by_id($content, $row_id, $replacement);
			if ($updated !== $content) {
				return $updated;
			}
		}

		return self::inject_grid_after_heading_row($content, self::SERMON_HEADING_TEXT, $grid, 'ibvpYoutubeSermons');
	}

	private static function inject_sermons_archive(string $content): string {
		if (strpos($content, 'data-ibvp-archive-sermons="1"') !== false) {
			return $content;
		}

		$grid = self::render_grid(self::ARCHIVE_LIMIT, true);
		if ($grid === '') {
			return $content;
		}

		$updated = self::inject_grid_after_heading_row($content, 'Sermones', $grid, 'ibvpYoutubeSermonsArchive');
		if ($updated !== $content) {
			return $updated;
		}

		$posts_pos = strpos($content, 'class="brz-posts ');
		if ($posts_pos === false) {
			return $content;
		}

		$before = substr($content, 0, $posts_pos);
		$row_start = strrpos($before, '<div class="brz-row__container');
		if ($row_start === false) {
			return $content;
		}

		return substr($content, 0, $row_start) . self::row_wrapper($grid) . substr($content, $row_start);
	}

	private static function is_sermon_grid_placed_correctly(string $content): bool {
		return self::is_grid_after_heading_row($content, self::SERMON_HEADING_TEXT, 'ibvp-sermon-grid', [
			'Últimos Artículos',
			'Otras Declaraciones',
			'Otros Distintivos',
			'Reuniones',
			'Ubicación',
		]);
	}

	private static function inject_grid_after_heading_row(string $content, string $heading_text, string $grid, string $row_id): string {
		if (strpos($content, 'data-brz-custom-id="' . $row_id . '"') !== false) {
			if (self::is_sermon_grid_placed_correctly($content)) {
				return $content;
			}

			$content = self::replace_row_by_id($content, $row_id, '');
		}

		$row_end = self::find_row_end_for_heading($content, $heading_text);
		if ($row_end === null) {
			return $content;
		}

		if (self::next_row_has_section_heading($content, $row_end)) {
			return substr($content, 0, $row_end) . self::row_wrapper($grid) . substr($content, $row_end);
		}

		return self::replace_or_insert_row($content, $row_end, $grid, $row_id);
	}

	private static function replace_or_insert_row(string $content, int $row_end, string $grid, string $row_id): string {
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

	private static function has_sermon_heading(string $content): bool {
		return self::find_verified_heading($content, self::SERMON_HEADING_TEXT) !== null;
	}

	/**
	 * @return list<array{title: string, url: string, thumbnail: string, published: string}>
	 */
	private static function fetch_videos(): array {
		$cached = get_transient(self::CACHE_KEY);
		if (is_array($cached)) {
			return $cached;
		}

		$feed_url = 'https://www.youtube.com/feeds/videos.xml?channel_id=' . self::CHANNEL_ID;
		$response = wp_remote_get($feed_url, [
			'timeout' => 15,
			'headers' => [
				'Accept' => 'application/atom+xml, application/xml, text/xml, */*',
			],
		]);

		if (is_wp_error($response)) {
			return [];
		}

		$body = wp_remote_retrieve_body($response);
		if (!is_string($body) || $body === '') {
			return [];
		}

		libxml_use_internal_errors(true);
		$xml = simplexml_load_string($body);
		if ($xml === false) {
			return [];
		}

		$xml->registerXPathNamespace('media', 'http://search.yahoo.com/mrss/');
		$xml->registerXPathNamespace('yt', 'http://www.youtube.com/xml/schemas/2015');

		$videos = [];
		foreach ($xml->entry as $entry) {
			if (count($videos) >= self::FEED_LIMIT) {
				break;
			}

			$namespaces = $entry->getNamespaces(true);
			$yt = $entry->children($namespaces['yt'] ?? 'http://www.youtube.com/xml/schemas/2015');
			$media = $entry->children($namespaces['media'] ?? 'http://search.yahoo.com/mrss/');

			$video_id = (string) ($yt->videoId ?? '');
			$title = trim(html_entity_decode((string) $entry->title, ENT_QUOTES, 'UTF-8'));
			$published = (string) $entry->published;
			$thumbnail = '';

			if (isset($media->group->thumbnail)) {
				$thumbnail = (string) $media->group->thumbnail->attributes()->url;
			}

			if ($video_id === '' || $title === '') {
				continue;
			}

			$thumbnail = self::thumbnail_url($video_id);

			$videos[] = [
				'title' => self::normalize_title($title),
				'url' => 'https://www.youtube.com/watch?v=' . rawurlencode($video_id),
				'thumbnail' => $thumbnail,
				'published' => $published,
			];
		}

		set_transient(self::CACHE_KEY, $videos, self::CACHE_TTL);

		return $videos;
	}

	private static function thumbnail_url(string $video_id): string {
		$maxres = 'https://i.ytimg.com/vi/' . rawurlencode($video_id) . '/maxresdefault.jpg';
		if (self::youtube_thumbnail_available($maxres)) {
			return $maxres;
		}

		return self::thumbnail_fallback_url($video_id);
	}

	private static function thumbnail_fallback_url(string $video_id): string {
		return 'https://i.ytimg.com/vi/' . rawurlencode($video_id) . '/hqdefault.jpg';
	}

	private static function youtube_thumbnail_available(string $url): bool {
		$response = wp_remote_head($url, ['timeout' => 5]);
		if (is_wp_error($response)) {
			return false;
		}

		if ((int) wp_remote_retrieve_response_code($response) !== 200) {
			return false;
		}

		// YouTube responde 200 con una imagen gris ~1–2 KB cuando maxres no existe.
		$length = (int) wp_remote_retrieve_header($response, 'content-length');

		return $length > 10000;
	}

	private static function normalize_title(string $title): string {
		$title = preg_replace('/\s+[Ii]\s+/', ' | ', $title) ?? $title;

		return trim($title);
	}

	private static function format_date(string $iso_date): string {
		$timestamp = strtotime($iso_date);
		if ($timestamp === false) {
			return '';
		}

		return date_i18n('j \d\e F Y', $timestamp);
	}

	private static function pastor_avatar_url(): string {
		$candidates = [
			'/wp-content/uploads/brizy/imgs/pastor-rodrigo-305x345x0x11x305x165x1721876976.png',
			'/wp-content/uploads/2025/03/pastor-rodrigo-edited.png',
		];

		foreach ($candidates as $path) {
			$file = ABSPATH . ltrim($path, '/');
			if (is_readable($file)) {
				return home_url($path);
			}
		}

		return '';
	}

	private static function render_grid(int $limit = self::LIMIT, bool $archive = false): string {
		$videos = array_slice(self::fetch_videos(), 0, max(1, $limit));
		if ($videos === []) {
			return '';
		}

		$variants = ['navy', 'forest', 'mint'];
		$avatar = self::pastor_avatar_url();
		$cards = '';

		foreach ($videos as $index => $video) {
			$variant = $variants[$index % count($variants)];
			$date = self::format_date($video['published']);
			$cards .= self::render_card($video, $variant, $date, $avatar);
		}

		$attrs = 'data-ibvp-source="youtube"';
		if ($archive) {
			$attrs .= ' data-ibvp-archive-sermons="1"';
		}

		return '<div class="ibvp-sermon-grid" ' . $attrs . '>' . $cards . '</div>';
	}

	/**
	 * @param array{title: string, url: string, thumbnail: string, published: string} $video
	 */
	private static function render_card(array $video, string $variant, string $date, string $avatar): string {
		unset($avatar);

		$date_markup = $date !== ''
			? '<p class="ibvp-sermon-card__date">' . esc_html($date) . '</p>'
			: '';

		$video_id = '';
		if (preg_match('/[?&]v=([^&]+)/', $video['url'], $matches) === 1) {
			$video_id = $matches[1];
		}

		$thumb_fallback = $video_id !== '' ? self::thumbnail_fallback_url($video_id) : $video['thumbnail'];
		$thumb_mq = $video_id !== ''
			? 'https://i.ytimg.com/vi/' . rawurlencode($video_id) . '/mqdefault.jpg'
			: $thumb_fallback;

		return '<article class="ibvp-sermon-card ibvp-sermon-card--' . esc_attr($variant) . '">'
			. '<a class="ibvp-sermon-card__link" href="' . esc_url($video['url']) . '" target="_blank" rel="noopener noreferrer">'
			. '<span class="ibvp-sermon-card__badge" aria-hidden="true">'
			. '<svg viewBox="0 0 24 24" width="16" height="16" focusable="false"><path fill="currentColor" d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3zM5 5h7v2H7v10h10v-5h2v7H5V5z"/></svg>'
			. '</span>'
			. '<div class="ibvp-sermon-card__media">'
			. '<img class="ibvp-sermon-card__thumb" src="' . esc_url($video['thumbnail']) . '"'
			. ' data-fallback="' . esc_url($thumb_fallback) . '"'
			. ' data-mq="' . esc_url($thumb_mq) . '"'
			. ' onerror="if(this.dataset.fallback&amp;&amp;this.src!==this.dataset.fallback){this.src=this.dataset.fallback;}else if(this.dataset.mq&amp;&amp;this.src!==this.dataset.mq){this.src=this.dataset.mq;}"'
			. ' alt="" loading="lazy" decoding="async">'
			. '</div>'
			. '<div class="ibvp-sermon-card__body">'
			. '<h3 class="ibvp-sermon-card__title">' . esc_html($video['title']) . '</h3>'
			. $date_markup
			. '</div>'
			. '</a>'
			. '</article>';
	}

	private static function row_wrapper(string $grid): string {
		return '<div class="brz-row__container brz-css-d-row-row" data-brz-custom-id="ibvpYoutubeSermons">'
			. '<div class="brz-row brz-css-d-row-container">'
			. '<div class="brz-columns brz-css-d-column-column" data-brz-custom-id="ibvpYoutubeSermonsCol">'
			. '<div class="brz-column__items brz-css-d-column-bg">'
			. '<div class="brz-css-d-wrapper brz-wrapper">'
			. $grid
			. '</div></div></div></div></div>';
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

IBVP_YouTube_Sermons::boot();
