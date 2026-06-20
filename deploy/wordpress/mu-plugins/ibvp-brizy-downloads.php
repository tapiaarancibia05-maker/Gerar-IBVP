<?php
/**
 * Plugin Name: IBVP Brizy Downloads
 * Description: Corrige enlaces PDF y shortcodes en artículos Brizy.
 * Version: 1.5.10
 */

if (!defined('ABSPATH')) {
	exit;
}

final class IBVP_Brizy_Downloads {
	private const UPLOAD_SUBDIR = '/uploads/2021/01/';
	private const CSS_VERSION = '1.5.3';

	private const DISTINTIVOS_FALLBACK_IMAGES = [
		'/wp-content/uploads/brizy/imgs/reunion-570x380x0x124x570x256x1781664712.jpg',
		'/wp-content/uploads/brizy/imgs/oracion-578x385x0x64x578x258x1781664695.jpg',
		'/wp-content/uploads/brizy/imgs/pastor-rodrigo-305x345x0x11x305x165x1721876976.png',
	];

	/** Loops Brizy de listados de distintivos (página y artículos). */
	private const DISTINTIVOS_LIST_CONFIGS = [
		[
			'posts_id' => 'cGZTgCIqckLM',
			'row_id' => 'jO76c0ziCkmZ',
			'featured_img_id' => 'qS73EDNRQfpU',
			'content_column_id' => 'vn66C67TnOam',
			'avatar_id' => 'yUq2ccZhYjqO',
			'author_id' => 'oUrzc6LN5odT',
		],
		[
			'posts_id' => 'pJFCimUUmZgk',
			'row_id' => 'veByybciB4fi',
			'featured_img_id' => 'b8ZGZ6lv43qI',
			'avatar_id' => 'mhd98rKf1U5K',
			'author_id' => 'oK4TV1KnhAdQ',
		],
		[
			'posts_id' => 'tdU8tPgamQsv',
			'row_id' => 'wNFYLvsMfiRZ',
			'featured_img_id' => 'nC2t9RK4lWJQ',
			'avatar_id' => 'kZfj0IzVLIEe',
			'author_id' => 'bV2MvPtHmJ16',
		],
	];

	private const DISTINTIVOS_POSTS_VERSION = '8';

	/** Archivos de sermones y artículos (páginas lista). */
	private const ARCHIVE_LIST_CONFIGS = [
		[
			'page' => 'sermones',
			'categories' => [],
			'posts_id' => 'grhueodisjxznfccnumbqogoddsaaqmxeeyj',
			'featured_img_id' => 'ufvdgbbapalfmdvuoqcminlixzqyriqwvfwd',
			'avatar_id' => 'fqbnyvisoomhkbflzkdylkouugfsqwrmnuto',
			'author_id' => 'naoajpaidiritlmjlnwemopfhqvlrnhyhbdu',
			'hero_lorem_id' => 'rsosebrhjxfhtacqexbtyfvdteeltahyzofp',
			'strip_author' => false,
		],
		[
			'page' => 'articulos',
			'categories' => ['distintivo', 'declaracion-doctrinal', 'articulo'],
			'posts_id' => 'sJIHCTwUCuX9',
			'featured_img_id' => 'xYlXbZOIGd3D',
			'content_column_id' => 'm9E8Jrc9mck0',
			'avatar_id' => 'u7E2e9YWo_j8',
			'author_id' => 'nIeuBT6ZfrQV',
			'hero_lorem_id' => 'eGQvagINhH8y',
			'strip_author' => true,
		],
	];

	private const ARCHIVE_POSTS_VERSION = '8';

	/** Filas nativas Brizy con tarjetas de Reuniones (reemplazar por markup unificado). */
	private const REUNIONES_CARD_ROW_IDS = [
		'yFglSKaqj6VA', // home
		'xSmEW6g5DOzv', // quiénes somos
		'vPrQTqoTSQBN', // distintivos
		'urYnnuTzZFhh', // plantilla artículos B
		'jPoJznvsu8pY', // plantilla artículos A
	];

	public static function boot(): void {
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_assets']);
		add_filter('the_content', [self::class, 'fix_content'], 9);
		add_filter('the_content', [self::class, 'mark_readable_headings'], 96);
		add_filter('the_content', [self::class, 'fix_article_reuniones'], 96);
		add_filter('the_content', [self::class, 'fix_distintivos_hero'], 99);
		add_filter('the_content', [self::class, 'fix_quienes_somos_hero'], 99);
		add_filter('the_content', [self::class, 'fix_quienes_somos_bio_duplicate'], 99);
		add_filter('the_content', [self::class, 'fix_archive_hero'], 99);
		add_filter('the_content', [self::class, 'fix_archive_posts'], 100);
		add_filter('the_content', [self::class, 'fix_distintivos_post_authors'], 99);
		add_filter('the_content', [self::class, 'strip_post_card_authors'], 101);
		add_filter('the_content', [self::class, 'fix_distintivos_posts_layout'], 100);
		add_filter('the_content', [self::class, 'fix_ibvp_contact'], 99);
		add_filter('the_content', [self::class, 'fix_ibvp_address'], 99);
		add_filter('the_content', [self::class, 'fix_ibvp_map'], 99);
		add_filter('the_content', [self::class, 'fix_ibvp_orthography'], 101);
		add_filter('brizy_content', [self::class, 'fix_distintivos_post_authors'], 99);
		add_filter('brizy_content', [self::class, 'strip_post_card_authors'], 101);
		add_filter('brizy_content', [self::class, 'fix_distintivos_posts_layout'], 100);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_distintivos_post_authors'], 99);
		add_filter('brizy_template_content_compiled', [self::class, 'strip_post_card_authors'], 101);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_distintivos_posts_layout'], 100);
		add_filter('brizy_content', [self::class, 'mark_readable_headings'], 96);
		add_filter('brizy_content', [self::class, 'fix_article_reuniones'], 96);
		add_filter('brizy_content', [self::class, 'fix_quienes_somos_hero'], 99);
		add_filter('brizy_content', [self::class, 'fix_quienes_somos_bio_duplicate'], 99);
		add_filter('brizy_content', [self::class, 'fix_archive_hero'], 99);
		add_filter('brizy_content', [self::class, 'fix_archive_posts'], 100);
		add_filter('brizy_content', [self::class, 'fix_ibvp_address'], 99);
		add_filter('brizy_content', [self::class, 'fix_ibvp_map'], 99);
		add_filter('brizy_content', [self::class, 'fix_ibvp_orthography'], 101);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_ibvp_contact'], 99);
		add_filter('brizy_template_content_compiled', [self::class, 'mark_readable_headings'], 96);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_article_reuniones'], 96);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_archive_hero'], 99);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_archive_posts'], 100);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_ibvp_address'], 99);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_ibvp_map'], 99);
		add_filter('brizy_template_content_compiled', [self::class, 'fix_ibvp_orthography'], 101);
		add_filter('the_content', [self::class, 'ensure_reuniones_section'], 100);
		add_filter('brizy_content', [self::class, 'ensure_reuniones_section'], 100);
		add_filter('brizy_template_content_compiled', [self::class, 'ensure_reuniones_section'], 100);
	}

	public static function enqueue_assets(): void {
		if (!is_front_page() && !is_page(['distintivos', 'quienes-somos', 'sermones', 'articulos']) && !is_single()) {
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

	public static function fix_content(string $content): string {
		if (!is_singular()) {
			return $content;
		}

		$content = str_replace('http:///wp-content/', home_url('/wp-content/'), $content);

		$pdf_url = self::pdf_url_for_current_post();
		if ($pdf_url === null) {
			return $content;
		}

		$content = preg_replace(
			'#https?://[^"\']*/wp-content/uploads/2021/01/[^"\']+\.pdf#i',
			esc_url($pdf_url),
			$content
		) ?? $content;

		return $content;
	}

	public static function mark_readable_headings(string $content): string {
		if (strpos($content, 'brz-root') === false) {
			return $content;
		}

		$headings = [
			'Últimos Sermones' => 'ibvp-heading-sermons',
			'Últimos Artículos' => 'ibvp-heading-articles',
		];

		foreach ($headings as $text => $class) {
			$content = preg_replace_callback(
				'/(<div class="brz-rich-text)([^"]*"[^>]*data-brz-custom-id="[^"]+"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si',
				static function (array $match) use ($text, $class): string {
					$plain = html_entity_decode(wp_strip_all_tags($match[3]), ENT_QUOTES, 'UTF-8');
					if (mb_stripos($plain, $text) === false) {
						return $match[0];
					}

					if (str_contains($match[1] . $match[2], $class)) {
						return $match[0];
					}

					return $match[1] . ' ' . $class . $match[2] . $match[3] . $match[4];
				},
				$content
			) ?? $content;
		}

		return $content;
	}

	public static function ensure_reuniones_section(string $content): string {
		if (strpos($content, 'brz-root') === false || !is_single()) {
			return $content;
		}

		if (self::find_verified_heading($content, 'Reuniones') !== null) {
			return self::fix_article_reuniones($content);
		}

		if (strpos($content, 'data-brz-custom-id="vFQPv3a2EyWM"') === false) {
			return $content;
		}

		$ubicacion_pos = self::find_verified_heading($content, 'Ubicación');
		if ($ubicacion_pos === null) {
			return $content;
		}

		$before = substr($content, 0, $ubicacion_pos);
		$row_start = strrpos($before, '<div class="brz-row__container');
		if ($row_start === false) {
			return $content;
		}

		$section = self::reuniones_heading_row() . self::article_reuniones_row();

		return substr($content, 0, $row_start) . $section . substr($content, $row_start);
	}

	private static function reuniones_heading_row(): string {
		return '<div class="brz-row__container brz-css-d-row-row" data-brz-custom-id="ibvpReunionesHeadingRow">'
			. '<div class="brz-row brz-css-d-row-container">'
			. '<div class="brz-columns brz-css-d-column-column" data-brz-custom-id="ibvpReunionesHeadingCol">'
			. '<div class="brz-column__items brz-css-d-column-bg">'
			. '<div class="brz-css-d-wrapper brz-wrapper">'
			. '<div class="brz-rich-text brz-rich-text__custom brz-css-d-richtext ibvp-heading-reuniones" data-brz-custom-id="ibvpReunionesHeading">'
			. '<div data-brz-translate-text="1"><p class="brz-text-lg-center">'
			. '<span class="brz-cp-color1">Reuniones</span></p></div></div>'
			. '</div></div></div></div></div>';
	}

	public static function fix_article_reuniones(string $content): string {
		if (strpos($content, 'brz-root') === false) {
			return $content;
		}

		if (strpos($content, 'data-ibvp-reuniones-version="5"') !== false) {
			return $content;
		}

		if (strpos($content, 'data-brz-custom-id="ibvpReunionesRow"') !== false) {
			$content = self::replace_row_by_id($content, 'ibvpReunionesRow', '');
		}

		if (self::find_verified_heading($content, 'Reuniones') === null
			&& stripos($content, 'Servicio Dominical') === false) {
			return $content;
		}

		return self::replace_known_reuniones_rows($content);
	}

	private static function replace_known_reuniones_rows(string $content): string {
		foreach (self::REUNIONES_CARD_ROW_IDS as $row_id) {
			if (strpos($content, 'data-brz-custom-id="' . $row_id . '"') === false) {
				continue;
			}

			$updated = self::replace_row_by_id($content, $row_id, self::article_reuniones_row());
			if ($updated !== $content) {
				return $updated;
			}
		}

		$pos = stripos($content, 'Servicio Dominical');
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

		return substr($content, 0, $start) . self::article_reuniones_row() . substr($content, $end);
	}

	private static function article_reuniones_row(): string {
		$reunion_img = home_url('/wp-content/uploads/brizy/imgs/reunion-570x380x0x124x570x256x1781664712.jpg');
		$oracion_img = home_url('/wp-content/uploads/brizy/imgs/oracion-578x385x0x64x578x258x1781664695.jpg');

		$servicio = '<div class="brz-columns brz-css-d-column-column ibvp-reuniones-col ibvp-reuniones-col--dominical" data-brz-custom-id="ibvpServicioDominical">'
			. '<div class="brz-bg"><div class="brz-bg-color"></div></div>'
			. '<div class="brz-column__items brz-css-d-column-bg ibvp-reuniones-col__items">'
			. '<div class="brz-css-d-wrapper brz-wrapper ibvp-reuniones-col__image-wrap">'
			. '<div class="brz-image" data-brz-custom-id="ibvpServicioImg">'
			. '<picture class="brz-picture brz-d-block brz-p-relative">'
			. '<img decoding="async" class="brz-img" src="' . esc_url($reunion_img) . '" loading="lazy" alt="Servicio Dominical">'
			. '</picture></div></div>'
			. '<div class="brz-css-d-wrapper brz-wrapper"><div class="brz-rich-text brz-rich-text__custom brz-css-d-richtext">'
			. '<div data-brz-translate-text="1"><p class="brz-text-lg-center ibvp-reuniones-col__title">'
			. '<span class="ibvp-reuniones-col__title-text">Servicio Dominical</span></p></div></div></div>'
			. '<div class="brz-css-d-wrapper brz-wrapper"><div class="brz-line brz-line-default brz-css-d-line"><hr class="brz-hr"></div></div>'
			. '<div class="brz-css-d-wrapper brz-wrapper"><div class="brz-rich-text brz-rich-text__custom brz-css-d-richtext">'
			. '<div data-brz-translate-text="1"><p class="brz-text-lg-center ibvp-reuniones-col__time">'
			. '<span class="brz-cp-color7">Domingos 11:40 hrs.</span></p></div></div></div>'
			. '</div></div>';

		$estudio = '<div class="brz-columns brz-css-d-column-column ibvp-reuniones-col ibvp-reuniones-col--estudio" data-brz-custom-id="ibvpEstudioBiblico">'
			. '<div class="brz-bg"><div class="brz-bg-color"></div></div>'
			. '<div class="brz-column__items brz-css-d-column-bg ibvp-reuniones-col__items">'
			. '<div class="brz-css-d-wrapper brz-wrapper ibvp-reuniones-col__image-wrap">'
			. '<div class="brz-image" data-brz-custom-id="ibvpEstudioImg">'
			. '<picture class="brz-picture brz-d-block brz-p-relative">'
			. '<img decoding="async" class="brz-img" src="' . esc_url($oracion_img) . '" loading="lazy" alt="Estudio Bíblico">'
			. '</picture></div></div>'
			. '<div class="brz-css-d-wrapper brz-wrapper"><div class="brz-rich-text brz-rich-text__custom brz-css-d-richtext">'
			. '<div data-brz-translate-text="1"><p class="brz-text-lg-center ibvp-reuniones-col__title">'
			. '<span class="ibvp-reuniones-col__title-text">Estudio Bíblico</span></p></div></div></div>'
			. '<div class="brz-css-d-wrapper brz-wrapper"><div class="brz-line brz-line-default brz-css-d-line"><hr class="brz-hr"></div></div>'
			. '<div class="brz-css-d-wrapper brz-wrapper"><div class="brz-rich-text brz-rich-text__custom brz-css-d-richtext">'
			. '<div data-brz-translate-text="1"><p class="brz-text-lg-center ibvp-reuniones-col__time">'
			. '<span class="brz-cp-color7">Martes 19:40 hrs.</span></p></div></div></div>'
			. '</div></div>';

		return '<style>'
			. '.ibvp-reuniones-col__image-wrap .brz-image{max-width:100%!important;width:100%!important;margin-inline:0!important}'
			. '.ibvp-reuniones-col__image-wrap .brz-picture{padding-top:44.65%!important;position:relative}'
			. '.ibvp-reuniones-col__image-wrap .brz-img{position:absolute;width:100%;height:100%;object-fit:cover}'
			. '</style>'
			. '<div class="brz-row__container brz-css-d-row-row" data-brz-custom-id="ibvpReunionesRow" data-ibvp-reuniones-version="5">'
			. '<div class="brz-row brz-css-d-row-container">'
			. $servicio
			. $estudio
			. '</div></div>';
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

	public static function fix_distintivos_hero(string $content): string {
		if (!is_page('distintivos') || strpos($content, 'brz-root') === false) {
			return $content;
		}

		$p_classes = 'brz-fs-xs-im-19 brz-fs-sm-im-19 brz-fs-lg-19 brz-lh-xs-im-1_2 brz-lh-sm-im-1_2 brz-lh-lg-1_3 brz-fw-xs-im-400 brz-fw-sm-im-400 brz-fw-lg-400 brz-ft-google brz-ff-noto_serif brz-ls-xs-im-0 brz-ls-sm-im-0 brz-ls-lg-0 brz-text-lg-center brz-text-sm-center brz-text-xs-center';
		$span_open = '<span style="color: rgb(255, 255, 255); opacity: 1;">';
		$replacement = sprintf(
			'<p class="%1$s">%2$sEstos distintivos expresan las convicciones bíblicas que guían la enseñanza, el culto y la vida de nuestra congregación.</span></p><p class="%1$s">%2$s<em>Le invitamos a conocer cada tema con mayor detalle.</em></span></p>',
			$p_classes,
			$span_open
		);

		$subtitle_pattern = '/(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="pvpDMOTyADfP"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si';
		if (!preg_match($subtitle_pattern, $content, $match)) {
			return $content;
		}

		$inner = $match[2];
		$needs_replace = stripos($inner, 'Lorem ipsum dolor sit amet') !== false
			|| stripos($inner, 'Estos distintivos expresan las convicciones bíblicas') !== false;

		if (!$needs_replace) {
			return $content;
		}

		$updated = $match[1] . $replacement . $match[3];

		return str_replace($match[0], $updated, $content);
	}

	public static function fix_quienes_somos_hero(string $content): string {
		if (!is_page('quienes-somos') || strpos($content, 'brz-root') === false) {
			return $content;
		}

		if (strpos($content, 'data-brz-custom-id="epEJtTJJ84qO"') === false) {
			return $content;
		}

		$pattern = '/<div id="" class="brz-css-d-wrapper[^"]*brz-wrapper[^"]*"[^>]*>\s*<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="epEJtTJJ84qO"[^>]*>.*?<\/div>\s*<\/div>/si';
		$result = preg_replace($pattern, '', $content, 1);

		return is_string($result) ? $result : $content;
	}

	public static function fix_quienes_somos_bio_duplicate(string $content): string {
		if (!is_page('quienes-somos') || strpos($content, 'data-brz-custom-id="qDIppkGyZkFL"') === false) {
			return $content;
		}

		$block_pattern = '/(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="qDIppkGyZkFL"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si';
		if (!preg_match($block_pattern, $content, $match)) {
			return $content;
		}

		if (substr_count($match[2], 'Vivimos en Chile durante un año') < 1) {
			return $content;
		}

		$dup_pattern = '/(enero del 2005\.<\/span>)\s*<span[^>]*>Vivimos en Chile durante un año.*?pensé\.<\/span>/si';
		$fixed_inner = preg_replace($dup_pattern, '$1', $match[2], 1);
		if (!is_string($fixed_inner) || $fixed_inner === $match[2]) {
			return $content;
		}

		return str_replace($match[0], $match[1] . $fixed_inner . $match[3], $content);
	}

	public static function fix_archive_hero(string $content): string {
		$config = self::archive_config_for_current_page();
		if ($config === null || strpos($content, 'brz-root') === false) {
			return $content;
		}

		$content = self::remove_rich_text_wrapper($content, $config['hero_lorem_id']);

		$result = preg_replace_callback(
			'/(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="'
			. preg_quote($config['hero_lorem_id'], '/')
			. '"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si',
			static function (array $match): string {
				$inner = $match[2];
				if (stripos($inner, 'lorem ipsum') === false && stripos($inner, 'sed ut perspiciatis') === false) {
					return $match[0];
				}

				return '';
			},
			$content
		);

		return is_string($result) ? $result : $content;
	}

	public static function fix_archive_posts(string $content): string {
		$config = self::archive_config_for_current_page();
		if ($config === null || strpos($content, 'brz-root') === false) {
			return $content;
		}

		if (($config['posts_id'] ?? '') !== '') {
			$content = self::normalize_posts_pagination($content, $config['posts_id']);
		}

		$version = self::ARCHIVE_POSTS_VERSION;
		$version_attr = 'data-ibvp-archive-posts-version="' . $version . '"';
		if (strpos($content, $version_attr) !== false) {
			return $content;
		}

		$categories = $config['categories'] ?? [];
		if (!is_array($categories)) {
			$categories = $categories !== '' ? [(string) $categories] : [];
		}

		$updated = $content;
		if ($categories !== []) {
			$updated = self::filter_posts_items_by_category($content, $categories);
		}

		if (($config['page'] ?? '') === 'sermones') {
			$updated = self::remove_native_posts_widget($updated, $config['posts_id']);
		}

		if (!empty($config['strip_author'])) {
			$updated = self::remove_distintivos_author_blocks($updated, $config);
		}

		$image_index = 0;
		$updated = preg_replace_callback(
			'#https?://[^"\']*/wp-content/plugins/brizy-pro/public/images/no-image\.png#',
			static function () use (&$image_index): string {
				return esc_url(self::distintivos_fallback_image_url($image_index++));
			},
			$updated
		) ?? $updated;

		if (($config['featured_img_id'] ?? '') !== ''
			&& strpos($updated, 'data-brz-custom-id="' . $config['featured_img_id'] . '"') !== false) {
			$image_index = 0;
			$featured_pattern = '/(<div class="brz-image[^"]*" data-brz-custom-id="'
				. preg_quote($config['featured_img_id'], '/')
				. '">[\s\S]*?<\/div>\s*<\/div>)/';

			$updated = preg_replace_callback(
				$featured_pattern,
				static function (array $match) use (&$image_index): string {
					$image_url = self::distintivos_fallback_image_url($image_index);
					$image_index++;

					return preg_replace(
						'#https?://[^"\']*/wp-content/plugins/brizy-pro/public/images/no-image\.png#',
						esc_url($image_url),
						$match[0]
					) ?? $match[0];
				},
				$updated
			) ?? $updated;
		}

		if (($config['posts_id'] ?? '') !== ''
			&& strpos($updated, 'data-brz-custom-id="' . $config['posts_id'] . '"') !== false) {
			$attributes = [
				'data-ibvp-archive-list' => $config['page'],
				'data-ibvp-archive-posts-version' => $version,
			];

			return self::mark_distintivos_posts_widget(
				$updated,
				$config['posts_id'],
				$attributes
			);
		}

		return preg_replace(
			'/(<div class="brz-posts)(\s+)/',
			'$1 data-ibvp-archive-list="' . $config['page'] . '" data-ibvp-archive-posts-version="' . $version . '"$2',
			$updated,
			1
		) ?? $updated;
	}

	private static function archive_config_for_current_page(): ?array {
		if (!is_page()) {
			return null;
		}

		$slug = get_post_field('post_name', get_queried_object_id());
		if (!is_string($slug) || $slug === '') {
			return null;
		}

		foreach (self::ARCHIVE_LIST_CONFIGS as $config) {
			if ($config['page'] === $slug) {
				return $config;
			}
		}

		return null;
	}

	private static function remove_native_posts_widget(string $content, string $posts_id): string {
		$marker = 'data-brz-custom-id="' . $posts_id . '"';
		$pos = strpos($content, $marker);
		if ($pos === false) {
			return $content;
		}

		$start = strrpos(substr($content, 0, $pos), '<div class="brz-posts ');
		if ($start === false) {
			return $content;
		}

		$depth = 0;
		$length = strlen($content);
		$i = $start;
		while ($i < $length) {
			if (preg_match('/<div\b/', $content, $match, PREG_OFFSET_CAPTURE, $i) && $match[0][1] === $i) {
				$depth++;
				$i += 4;
				continue;
			}

			if (preg_match('/<\/div>/', $content, $match, PREG_OFFSET_CAPTURE, $i) && $match[0][1] === $i) {
				$depth--;
				$i += 6;
				if ($depth === 0) {
					return substr($content, 0, $start) . substr($content, $i);
				}
				continue;
			}

			$i++;
		}

		return $content;
	}

	private static function remove_rich_text_wrapper(string $content, string $block_id): string {
		$pattern = '/<div id="" class="brz-css-d-wrapper[^"]*brz-wrapper[^"]*"[^>]*>\s*<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="'
			. preg_quote($block_id, '/')
			. '"[^>]*>.*?<\/div>\s*<\/div>/si';
		$result = preg_replace($pattern, '', $content);

		return is_string($result) ? $result : $content;
	}

	private static function remove_image_wrapper(string $content, string $block_id): string {
		$pattern = '/<div id="" class="brz-css-d-wrapper[^"]*brz-wrapper[^"]*"[^>]*>\s*<div class="brz-image[^"]*"[^>]*data-brz-custom-id="'
			. preg_quote($block_id, '/')
			. '"[^>]*>.*?<\/div>\s*<\/div>/si';
		$result = preg_replace($pattern, '', $content);

		return is_string($result) ? $result : $content;
	}

	private static function find_matching_div_close(string $content, int $start): ?int {
		if ($start < 0 || !preg_match('/<div\b/', $content, $match, PREG_OFFSET_CAPTURE, $start) || $match[0][1] !== $start) {
			return null;
		}

		$depth = 0;
		$length = strlen($content);
		$i = $start;

		while ($i < $length) {
			if (preg_match('/<div\b/', $content, $open, PREG_OFFSET_CAPTURE, $i) && $open[0][1] === $i) {
				$depth++;
				$i += 4;
				continue;
			}

			if (preg_match('/<\/div>/', $content, $close, PREG_OFFSET_CAPTURE, $i) && $close[0][1] === $i) {
				$depth--;
				$i += 6;
				if ($depth === 0) {
					return $i;
				}
				continue;
			}

			$i++;
		}

		return null;
	}

	private static function normalize_posts_pagination(string $content, string $posts_id): string {
		if (!preg_match('/<div class="brz-posts__pagination">[\s\S]*?<\/div>/', $content, $match, PREG_OFFSET_CAPTURE)) {
			return $content;
		}

		$pagination = $match[0][0];
		$offset = $match[0][1];
		$updated = substr($content, 0, $offset) . substr($content, $offset + strlen($pagination));

		$posts_pos = strpos($updated, 'data-brz-custom-id="' . $posts_id . '"');
		if ($posts_pos === false) {
			return $content;
		}

		$last_item = strrpos($updated, '<div class="brz-posts__item">', $posts_pos);
		if ($last_item === false) {
			return $content;
		}

		$item_end = self::find_matching_div_close($updated, $last_item);
		if ($item_end === null) {
			return $content;
		}

		return substr($updated, 0, $item_end) . $pagination . substr($updated, $item_end);
	}

	private static function filter_posts_items_by_category(string $content, array $category_slugs): string {
		if ($category_slugs === []) {
			return $content;
		}

		$delimiter = '<div class="brz-posts__item">';
		$first = strpos($content, $delimiter);
		if ($first === false) {
			return $content;
		}

		$result = substr($content, 0, $first);
		$pos = $first;

		while (($start = strpos($content, $delimiter, $pos)) !== false) {
			$next = strpos($content, $delimiter, $start + strlen($delimiter));
			$pagination = strpos($content, '<div class="brz-posts__pagination">', $start);
			$end = strlen($content);

			if ($next !== false) {
				$end = $next;
			} elseif ($pagination !== false) {
				$end = $pagination;
			}

			$item = substr($content, $start, $end - $start);
			if (preg_match('/href="([^"]+)"/', $item, $match) && self::post_href_matches_categories($match[1], $category_slugs)) {
				$result .= $item;
			}

			$pos = $end;
		}

		$result .= substr($content, $pos);

		if (strpos($result, $delimiter) === false) {
			$result = preg_replace('/<div class="brz-posts__pagination">[\s\S]*?<\/div>/', '', $result) ?? $result;
		}

		return $result;
	}

	private static function post_href_matches_categories(string $href, array $category_slugs): bool {
		foreach ($category_slugs as $category_slug) {
			if (self::post_href_matches_category($href, $category_slug)) {
				return true;
			}
		}

		return false;
	}

	private static function post_href_matches_category(string $href, string $category_slug): bool {
		$post_id = url_to_postid($href);
		if ($post_id <= 0) {
			$path = trim((string) wp_parse_url($href, PHP_URL_PATH), '/');
			$post = get_page_by_path($path, OBJECT, 'post');
			$post_id = $post instanceof WP_Post ? (int) $post->ID : 0;
		}

		if ($post_id <= 0) {
			return false;
		}

		return has_category($category_slug, $post_id);
	}

	public static function fix_distintivos_post_authors(string $content): string {
		if (!self::should_fix_distintivos_lists($content)) {
			return $content;
		}

		$content = self::strip_injected_post_authors($content);

		foreach (self::DISTINTIVOS_LIST_CONFIGS as $config) {
			$content = self::remove_distintivos_author_blocks($content, $config);
		}

		return $content;
	}

	public static function strip_post_card_authors(string $content): string {
		if (strpos($content, 'brz-root') === false
			&& strpos($content, 'ibvp-article-grid') === false) {
			return $content;
		}

		return self::strip_injected_post_authors($content);
	}

	private static function strip_injected_post_authors(string $content): string {
		$patterns = [
			'/<div class="ibvp-distintivos-author">[\s\S]*?<\/div>/si',
			'/<div class="ibvp-article-card__author">[\s\S]*?<\/div>/si',
		];

		foreach ($patterns as $pattern) {
			$result = preg_replace($pattern, '', $content);
			if (is_string($result)) {
				$content = $result;
			}
		}

		return $content;
	}

	private static function remove_distintivos_author_blocks(string $content, array $config): string {
		$updated = $content;

		if (($config['avatar_id'] ?? '') !== '') {
			$updated = self::remove_image_wrapper($updated, $config['avatar_id']);
		}

		if (($config['author_id'] ?? '') !== '') {
			$updated = self::remove_rich_text_wrapper($updated, $config['author_id']);
		}

		$updated = self::normalize_posts_row_column_closes($updated, $config);

		return $updated;
	}

	private static function posts_row_content_column_pattern(array $config): string {
		$content_id = $config['content_column_id'] ?? '';
		if ($content_id !== '') {
			return '<div class="brz-columns[^>]*data-brz-custom-id="' . preg_quote($content_id, '/') . '"';
		}

		return '<div class="brz-columns';
	}

	private static function normalize_posts_row_column_closes(string $content, array $config): string {
		$featured_id = $config['featured_img_id'] ?? '';
		if ($featured_id === '') {
			return $content;
		}

		// Tras quitar autor o reparaciones previas quedan 3 o 7+ cierres; la fila necesita exactamente 4.
		$pattern = '/(data-brz-custom-id="' . preg_quote($featured_id, '/')
			. '"[^>]*>.*?<\/picture>)\s*(?:<\/div>\s*)+(\s*('
			. self::posts_row_content_column_pattern($config) . '))/si';
		$updated = preg_replace($pattern, '$1</div></div></div></div>$2', $content);

		return is_string($updated) ? $updated : $content;
	}

	public static function fix_distintivos_posts_layout(string $content): string {
		if (!self::should_fix_distintivos_lists($content)) {
			return $content;
		}

		foreach (self::DISTINTIVOS_LIST_CONFIGS as $config) {
			$content = self::apply_distintivos_posts_layout($content, $config);
			if (($config['posts_id'] ?? '') !== '') {
				$content = self::normalize_posts_pagination($content, $config['posts_id']);
			}
		}

		return $content;
	}

	private static function should_fix_distintivos_lists(string $content): bool {
		if (strpos($content, 'brz-root') === false) {
			return false;
		}

		if (is_page('distintivos') || is_singular()) {
			return true;
		}

		return stripos($content, 'Otros Distintivos') !== false
			|| stripos($content, 'Otras Declaraciones') !== false;
	}

	private static function apply_distintivos_posts_layout(string $content, array $config): string {
		$posts_id = $config['posts_id'];
		$row_id = $config['row_id'];
		$featured_img_id = $config['featured_img_id'];
		$version = self::DISTINTIVOS_POSTS_VERSION;

		if (strpos($content, 'data-brz-custom-id="' . $posts_id . '"') === false) {
			return $content;
		}

		if (preg_match('/data-brz-custom-id="' . preg_quote($posts_id, '/') . '"[^>]*data-ibvp-distintivos-posts-version="' . preg_quote($version, '/') . '"/', $content)) {
			return $content;
		}

		$updated = $content;

		$updated = preg_replace(
			'/(<div class="brz-posts__wrapper">\s*<div class="brz-posts__item">[\s\S]*?<\/a><\/div><\/div><\/div><\/div>)\s*<\/div>\s*(?=<div class="brz-posts__item">)/',
			'$1',
			$updated
		) ?? $updated;

		$image_index = 0;
		$featured_pattern = '/(<div class="brz-image[^"]*" data-brz-custom-id="'
			. preg_quote($featured_img_id, '/')
			. '">[\s\S]*?<\/div>\s*<\/div>)/';

		$updated = preg_replace_callback(
			$featured_pattern,
			static function (array $match) use (&$image_index): string {
				$image_url = self::distintivos_fallback_image_url($image_index);
				$image_index++;

				return preg_replace(
					'#https?://[^"\']*/wp-content/plugins/brizy-pro/public/images/no-image\.png#',
					esc_url($image_url),
					$match[0]
				) ?? $match[0];
			},
			$updated
		) ?? $updated;

		$updated = self::mark_distintivos_posts_widget(
			$updated,
			$posts_id,
			[
				'data-ibvp-distintivos-list' => '1',
				'data-ibvp-distintivos-posts-version' => $version,
			]
		);

		if ($row_id !== '') {
			$updated = preg_replace(
				'/data-brz-custom-id="' . preg_quote($row_id, '/') . '"/',
				'data-brz-custom-id="' . $row_id . '" data-ibvp-distintivos-list-row="1"',
				$updated,
				1
			) ?? $updated;
		}

		return $updated;
	}

	private static function mark_distintivos_posts_widget(string $content, string $posts_id, array $attributes): string {
		$search = 'data-brz-custom-id="' . $posts_id . '"';
		$insert = $search;

		foreach ($attributes as $name => $value) {
			if (strpos($content, $name . '="' . $value . '"') !== false) {
				continue;
			}

			$insert .= ' ' . $name . '="' . $value . '"';
		}

		if ($insert === $search) {
			return $content;
		}

		return preg_replace('/' . preg_quote($search, '/') . '/', $insert, $content, 1) ?? $content;
	}

	private static function distintivos_fallback_image_url(int $index): string {
		$images = self::DISTINTIVOS_FALLBACK_IMAGES;
		$path = $images[$index % count($images)];
		$file = ABSPATH . ltrim($path, '/');

		if (is_readable($file)) {
			return home_url($path);
		}

		return home_url($images[0]);
	}

	public static function fix_ibvp_contact(string $content): string {
		$config = self::resolve_footer_config($content);
		if ($config === null || strpos($content, 'brz-root') === false) {
			return $content;
		}

		$content = self::replace_contact_block($content, $config['contact_id'], $config['contact_lines']);

		foreach ($config['extra_contact_ids'] ?? [] as $contact_id) {
			$content = self::replace_contact_block($content, $contact_id, $config['contact_lines']);
		}

		if (stripos($content, 'lorem ipsum dolor sit amet') !== false) {
			$content = preg_replace(
				'/(<div class="brz-rich-text[^"]*"[^>]*>\s*<div data-brz-translate-text="1">)\s*<p[^>]*>\s*<span[^>]*>\s*Lorem ipsum[\s\S]*?<\/span>\s*<\/p>\s*(<\/div>\s*<\/div>)/si',
				'$1' . self::contact_lines_markup($config['contact_lines']) . '$2',
				$content
			) ?? $content;
		}

		return $content;
	}

	private static function contact_lines_markup(array $lines): string {
		$p_classes = 'brz-lh-xs-1_2 brz-lh-sm-1_2 brz-lh-lg-1_3 brz-fw-xs-400 brz-fw-sm-400 brz-fw-lg-400 brz-ft-google brz-ff-noto_serif brz-fs-xs-21 brz-fs-sm-21 brz-fs-lg-21 brz-ls-xs-0 brz-ls-sm-0 brz-ls-lg-0 brz-text-lg-left';
		$span_open = '<span class="brz-cp-color7" style="opacity: 1;">';
		$markup = '';

		foreach ($lines as $line) {
			$markup .= sprintf('<p class="%1$s">%2$s%3$s</span></p>', $p_classes, $span_open, $line);
		}

		return $markup;
	}

	private static function replace_contact_block(string $content, string $contact_id, array $lines): string {
		$contact_pattern = '/(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="'
			. preg_quote($contact_id, '/')
			. '"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si';

		if (!preg_match($contact_pattern, $content, $match)) {
			return $content;
		}

		$inner = $match[2];
		$marker = $lines[0];
		if (stripos($inner, $marker) !== false && stripos($inner, 'lorem ipsum dolor sit amet') === false) {
			return $content;
		}

		$updated = $match[1] . self::contact_lines_markup($lines) . $match[3];

		return str_replace($match[0], $updated, $content);
	}

	public static function fix_ibvp_address(string $content): string {
		$config = self::resolve_footer_config($content);
		if ($config === null || strpos($content, 'brz-root') === false) {
			return $content;
		}

		$replacement = '<p class="brz-fs-xs-17 brz-fs-sm-17 brz-fs-lg-17 brz-lh-xs-1_2 brz-lh-sm-1_2 brz-lh-lg-1_5 brz-fw-xs-500 brz-fw-sm-400 brz-fw-lg-400 brz-ft-google brz-ff-noto_serif brz-ls-xs-0 brz-ls-sm-0 brz-ls-lg-0 brz-text-lg-left"><span style="color: rgb(29, 50, 66);">Teatro IPA – Condell 1345</span></p><p class="brz-fs-xs-17 brz-fs-sm-17 brz-fs-lg-17 brz-lh-xs-1_2 brz-lh-sm-1_2 brz-lh-lg-1_8 brz-fw-xs-500 brz-fw-sm-400 brz-fw-lg-400 brz-ft-google brz-ff-noto_serif brz-ls-xs-0 brz-ls-sm-0 brz-ls-lg-0 brz-text-lg-left"><span style="color: rgb(29, 50, 66);">Valparaíso, Chile</span></p>';

		$address_id = preg_quote($config['address_id'], '/');
		$address_pattern = '/(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="' . $address_id . '"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si';
		if (preg_match($address_pattern, $content, $match)) {
			$inner = $match[2];
			if (stripos($inner, 'Teatro IPA') === false || stripos($inner, 'Condell 1345') === false) {
				$updated = $match[1] . $replacement . $match[3];
				$content = str_replace($match[0], $updated, $content);
			}
		}

		return self::replace_placeholder_address($content);
	}

	private static function replace_placeholder_address(string $content): string {
		if (strpos($content, '548 Kacey Green') === false) {
			return $content;
		}

		$search = [
			'<span style="color: rgb(29, 50, 66);">548 Kacey Green Apt. 275 </span>',
			'<span style="color: rgb(29, 50, 66);">Valparaiso, CHILE. </span>',
			'548 Kacey Green Apt. 275',
			'Valparaiso, CHILE.',
		];
		$replace = [
			'<span style="color: rgb(29, 50, 66);">Teatro IPA – Condell 1345</span>',
			'<span style="color: rgb(29, 50, 66);">Valparaíso, Chile</span>',
			'Teatro IPA – Condell 1345',
			'Valparaíso, Chile',
		];

		return str_replace($search, $replace, $content);
	}

	public static function fix_ibvp_map(string $content): string {
		$config = self::resolve_footer_config($content);
		if ($config === null || strpos($content, 'brz-root') === false) {
			return $content;
		}

		$map_query = rawurlencode('Teatro IPA, Condell 1345, Valparaíso, Chile');
		$map_url = 'https://www.google.com/maps/embed/v1/place?key=AIzaSyCcywKcxXeMZiMwLDcLgyEnNglcLOyB_qw&q=' . $map_query . '&zoom=17';

		$map_id = preg_quote($config['map_id'], '/');
		$map_pattern = '/(<div class="brz-map[^"]*"[^>]*data-brz-custom-id="' . $map_id . '"[^>]*>.*?<iframe[^>]*src=")[^"]*(")/si';
		if (!preg_match($map_pattern, $content, $match)) {
			return $content;
		}

		if (stripos($match[0], 'Condell+1345') !== false || stripos($match[0], 'Condell%201345') !== false) {
			return $content;
		}

		$updated = $match[1] . $map_url . $match[2];

		return str_replace($match[0], $updated, $content);
	}

	public static function fix_ibvp_orthography(string $content): string {
		if (strpos($content, 'brz-root') === false) {
			return $content;
		}

		$search = [
			'Condell 1345, Valparaiso, Chile',
			'Condell 1345, Valparaiso',
			'Valparaiso, Chile',
		];
		$replace = [
			'Condell 1345, Valparaíso, Chile',
			'Condell 1345, Valparaíso',
			'Valparaíso, Chile',
		];

		return str_replace($search, $replace, $content);
	}

	private static function general_contact_lines(): array {
		return [
			'Si desea hacer una consulta o conocer mejor nuestra congregación, puede escribirnos mediante este formulario.',
			'Con gusto responderemos sus preguntas y, si lo desea, podremos orientarle sobre cómo visitarnos o participar de nuestras reuniones.',
		];
	}

	private static function distintivos_contact_lines(): array {
		return [
			'Si desea profundizar en alguno de estos temas, hacer una consulta o conocer mejor nuestra congregación, puede escribirnos mediante este formulario.',
			'Con gusto responderemos sus preguntas y, si lo desea, podremos orientarle sobre cómo visitarnos o participar de nuestras reuniones.',
		];
	}

	private static function resolve_footer_config(string $content): ?array {
		$pages = [
			'distintivos' => [
				'address_id' => 'tRA35DKZMcLQ',
				'map_id' => 'w9NoNpItXHV0',
				'contact_id' => 'jzwy97A9Fwkc',
				'contact_lines' => self::distintivos_contact_lines(),
			],
			'quienes-somos' => [
				'address_id' => 'j4k11J_7pItU',
				'map_id' => 'koLYnjHK24D9',
				'contact_id' => 'tU72q85FJnUN',
				'contact_lines' => self::general_contact_lines(),
			],
			'articulos' => [
				'address_id' => 'ul1blCfAG1qL',
				'map_id' => 'jnAvJZHHfILU',
				'contact_id' => 'fVgcMSBdaMjp',
				'contact_lines' => self::general_contact_lines(),
			],
		];

		foreach ($pages as $slug => $config) {
			if (is_page($slug)) {
				return $config;
			}
		}

		if (is_front_page() || strpos($content, 'data-brz-custom-id="w8CcVM02XO7Y"') !== false) {
			return [
				'address_id' => 'ccETIlCn12yl',
				'map_id' => 'fRQm28rF1tNJ',
				'contact_id' => 'w8CcVM02XO7Y',
				'contact_lines' => self::general_contact_lines(),
			];
		}

		// Plantilla Brizy de artículos B (categoría artículo / ceh).
		if (strpos($content, 'data-brz-custom-id="bt5v1jjZxLQv"') !== false
			|| strpos($content, 'data-brz-custom-id="d3d1BbGPBbzB"') !== false) {
			return [
				'address_id' => 'bt5v1jjZxLQv',
				'map_id' => 'mXoMqElekkgf',
				'contact_id' => 'z_n5VgQZMA4T',
				'contact_lines' => self::distintivos_contact_lines(),
			];
		}

		// Plantilla Brizy de artículos A (single distintivo / declaración).
		if (strpos($content, 'data-brz-custom-id="nvxGkzV5KzhH"') !== false
			|| strpos($content, 'data-brz-custom-id="tEYKuPs4IVeS"') !== false) {
			return [
				'address_id' => 'nvxGkzV5KzhH',
				'map_id' => 'hvzRNDd5u6ow',
				'contact_id' => 'nIpQHrRAOpzL',
				'contact_lines' => self::distintivos_contact_lines(),
			];
		}

		return null;
	}

	private static function pdf_url_for_current_post(): ?string {
		$post_id = (int) get_queried_object_id();
		if ($post_id <= 0) {
			return null;
		}

		$slug = get_post_field('post_name', $post_id);
		if (!is_string($slug) || $slug === '') {
			return null;
		}

		$uploads = wp_upload_dir();
		if (empty($uploads['basedir']) || empty($uploads['baseurl'])) {
			return null;
		}

		$dir = trailingslashit($uploads['basedir']) . '2021/01/';
		$slug_file = $dir . $slug . '.pdf';
		if (is_readable($slug_file)) {
			return home_url('/wp-content/uploads/2021/01/' . $slug . '.pdf');
		}

		$match = self::find_pdf_by_slug($dir, $slug);
		if ($match === null) {
			return null;
		}

		$segments = array_map('rawurlencode', array_filter(explode('/', $match), 'strlen'));

		return home_url('/wp-content/uploads/2021/01/' . implode('/', $segments));
	}

	private static function find_pdf_by_slug(string $dir, string $slug): ?string {
		if (!is_dir($dir)) {
			return null;
		}

		$files = glob($dir . '*.pdf') ?: [];
		if ($files === []) {
			return null;
		}

		$slug_key = self::normalize_key($slug);
		$best_name = null;
		$best_score = 0;

		foreach ($files as $path) {
			$name = basename($path);
			$score = 0;
			$file_key = self::normalize_key(pathinfo($name, PATHINFO_FILENAME));

			similar_text($slug_key, $file_key, $percent);
			$score = (int) round($percent);

			foreach (explode('-', $slug) as $part) {
				if (strlen($part) < 4) {
					continue;
				}
				if (str_contains($file_key, self::normalize_key($part))) {
					$score += 10;
				}
			}

			if ($score > $best_score) {
				$best_score = $score;
				$best_name = $name;
			}
		}

		return $best_score >= 55 ? $best_name : null;
	}

	private static function normalize_key(string $value): string {
		$value = remove_accents($value);
		$value = strtolower($value);
		$value = preg_replace('/[^a-z0-9]+/', '', $value) ?? '';

		return $value;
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

IBVP_Brizy_Downloads::boot();
