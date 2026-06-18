<?php
/**
 * Plugin Name: IBVP Brizy Downloads
 * Description: Corrige enlaces PDF y shortcodes en artículos Brizy.
 * Version: 1.2.5
 */

if (!defined('ABSPATH')) {
	exit;
}

final class IBVP_Brizy_Downloads {
	private const UPLOAD_SUBDIR = '/uploads/2021/01/';

	public static function boot(): void {
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_assets']);
		add_filter('the_content', [self::class, 'fix_content'], 9);
		add_filter('the_content', [self::class, 'fix_distintivos_hero'], 99);
		add_filter('the_content', [self::class, 'fix_distintivos_contact'], 99);
	}

	public static function enqueue_assets(): void {
		if (!is_page('distintivos')) {
			return;
		}

		$base = plugin_dir_url(__FILE__) . 'ibvp-site-header/';
		wp_enqueue_style(
			'ibvp-brizy-ui',
			$base . 'ibvp-brizy-ui.css',
			[],
			'1.2.3'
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

	public static function fix_distintivos_contact(string $content): string {
		if (!is_page('distintivos') || strpos($content, 'brz-root') === false) {
			return $content;
		}

		$p_classes = 'brz-lh-xs-1_2 brz-lh-sm-1_2 brz-lh-lg-1_3 brz-fw-xs-400 brz-fw-sm-400 brz-fw-lg-400 brz-ft-google brz-ff-noto_serif brz-fs-xs-21 brz-fs-sm-21 brz-fs-lg-21 brz-ls-xs-0 brz-ls-sm-0 brz-ls-lg-0 brz-text-lg-left';
		$span_open = '<span class="brz-cp-color7" style="opacity: 1;">';
		$replacement = sprintf(
			'<p class="%1$s">%2$sSi desea profundizar en alguno de estos temas, hacer una consulta o conocer mejor nuestra congregación, puede escribirnos mediante este formulario.</span></p><p class="%1$s">%2$sCon gusto responderemos sus preguntas y, si lo desea, podremos orientarle sobre cómo visitarnos o participar de nuestras reuniones.</span></p>',
			$p_classes,
			$span_open
		);

		$contact_pattern = '/(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="jzwy97A9Fwkc"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si';
		if (!preg_match($contact_pattern, $content, $match)) {
			return $content;
		}

		$inner = $match[2];
		$needs_replace = stripos($inner, 'Lorem ipsum dolor sit amet') !== false
			|| stripos($inner, 'Si desea profundizar en alguno de estos temas') !== false;

		if (!$needs_replace) {
			return $content;
		}

		if (stripos($inner, 'Si desea profundizar en alguno de estos temas') !== false
			&& stripos($inner, 'Lorem ipsum dolor sit amet') === false) {
			return $content;
		}

		$updated = $match[1] . $replacement . $match[3];

		return str_replace($match[0], $updated, $content);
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
}

IBVP_Brizy_Downloads::boot();
