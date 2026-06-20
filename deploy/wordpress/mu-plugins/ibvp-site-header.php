<?php
/**
 * Plugin Name: IBVP Site Header
 * Description: Cabecera nativa y ajustes de UI para páginas Brizy.
 * Version: 1.2.0
 */

if (!defined('ABSPATH')) {
	exit;
}

final class IBVP_Site_Header {
	private const VERSION = '1.2.0';

	private static bool $header_rendered = false;

	/** @var array<string, array{label: string, path: string}> */
	private const SECTION_PAGES = [
		'quienes-somos' => [
			'label' => '¿Quiénes Somos?',
			'path'  => '/quienes-somos/',
		],
		'distintivos' => [
			'label' => '¿En Qué Creemos?',
			'path'  => '/distintivos/',
		],
	];

	/** @var array<string, array{label: string, path: string}> */
	private const RECURSOS_PAGES = [
		'sermones' => [
			'label' => 'Sermones',
			'path'  => '/sermones/',
		],
		'articulos' => [
			'label' => 'Artículos',
			'path'  => '/articulos/',
		],
	];

	public static function boot(): void {
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_assets']);
		add_filter('body_class', [self::class, 'body_class']);
		add_action('wp_body_open', [self::class, 'render'], 5);
		add_filter('the_content', [self::class, 'prepend_header_to_content'], -11999);
	}

	public static function prepend_header_to_content(string $content): string {
		if (!self::needs_article_header() || self::$header_rendered) {
			return $content;
		}

		if (strpos($content, 'brz-root') === false) {
			return $content;
		}

		ob_start();
		self::output_header();

		return ob_get_clean() . $content;
	}

	private static function is_brizy_content(int $post_id): bool {
		if ($post_id <= 0) {
			return false;
		}

		if ((string) get_post_meta($post_id, 'brizy_enabled', true) === '1') {
			return true;
		}

		return class_exists('Brizy_Editor_Entity') && Brizy_Editor_Entity::isBrizyEnabled($post_id);
	}

	private static function is_brizy_article_post(int $post_id): bool {
		if ($post_id <= 0) {
			return false;
		}

		if (self::is_brizy_content($post_id)) {
			return true;
		}

		$uid = get_post_meta($post_id, 'brizy_post_uid', true);

		return is_string($uid) && $uid !== '';
	}

	private static function needs_article_header(): bool {
		if (!is_single()) {
			return false;
		}

		$post_id = (int) get_queried_object_id();
		if ($post_id <= 0) {
			return false;
		}

		if (self::is_brizy_article_post($post_id)) {
			return true;
		}

		// Artículos con plantilla Brizy aunque el editor no esté activo en el post.
		return get_post_type($post_id) === 'post';
	}

	public static function should_render(): bool {
		if (is_admin() || !is_page()) {
			return false;
		}

		$post_id = (int) get_queried_object_id();
		if ($post_id <= 0) {
			return false;
		}

		if (self::is_brizy_content($post_id)) {
			return true;
		}

		return is_page_template('brizy-blank-template.php');
	}


	public static function body_class(array $classes): array {
		if (self::should_render() || self::needs_article_header()) {
			$classes[] = 'ibvp-has-site-header';
		}

		return $classes;
	}

	public static function enqueue_assets(): void {
		if (!self::should_render() && !self::needs_article_header()) {
			return;
		}

		$base = plugin_dir_url(__FILE__) . 'ibvp-site-header/';

		wp_enqueue_style(
			'ibvp-site-header',
			$base . 'ibvp-header.css',
			[],
			self::VERSION
		);

		wp_enqueue_style(
			'ibvp-brizy-ui',
			$base . 'ibvp-brizy-ui.css',
			[],
			'1.4.4'
		);

		wp_enqueue_script(
			'ibvp-site-header',
			$base . 'ibvp-header.js',
			[],
			self::VERSION,
			true
		);
	}

	private static function logo_url(): string {
		$custom_logo_id = (int) get_theme_mod('custom_logo');
		if ($custom_logo_id > 0) {
			$src = wp_get_attachment_image_url($custom_logo_id, 'full');
			if (is_string($src) && $src !== '') {
				return $src;
			}
		}

		$uploads = wp_upload_dir();
		if (!empty($uploads['baseurl'])) {
			return trailingslashit($uploads['baseurl']) . '2024/03/wp-5d7582455fd1dd0f6a99be88798c8497.svg';
		}

		return '';
	}

	private static function title_lines(): array {
		$name = trim((string) get_bloginfo('name'));
		if ($name === '') {
			return ['Iglesia Bíblica de', 'Valparaíso'];
		}

		if (preg_match('/^(.+\sde)\s+(.+)$/u', $name, $matches)) {
			return [$matches[1], $matches[2]];
		}

		return [$name, ''];
	}

	private static function is_front_page(): bool {
		return is_front_page() || is_page('home');
	}

	private static function home_nav_item(): array {
		return [
			'label' => 'Home',
			'url'   => home_url('/'),
			'icon'  => 'home',
		];
	}

	private static function is_internal_url(string $url): bool {
		$home = home_url('/');
		$site = wp_parse_url($home);
		$target = wp_parse_url($url);

		if (!is_array($site) || !is_array($target)) {
			return false;
		}

		return ($target['host'] ?? '') === ($site['host'] ?? '')
			&& str_starts_with($url, $home);
	}

	private static function back_nav_url(): string {
		$referer = wp_get_referer();
		if (is_string($referer) && $referer !== '' && self::is_internal_url($referer)) {
			return $referer;
		}

		return home_url('/distintivos/');
	}

	private static function back_nav_item(): array {
		return [
			'label' => 'Atrás',
			'url'   => self::back_nav_url(),
			'icon'  => 'back',
		];
	}

	private static function current_page_slug(): string {
		if (!is_singular('page')) {
			return '';
		}

		$slug = get_post_field('post_name', get_queried_object_id());
		return is_string($slug) ? $slug : '';
	}

	private static function section_nav_item(string $slug): array {
		$section = self::SECTION_PAGES[$slug] ?? null;
		if ($section === null) {
			return [];
		}

		return [
			'label' => $section['label'],
			'url'   => home_url($section['path']),
		];
	}

	private static function recursos_nav_item(): array {
		$children = [];

		foreach (self::RECURSOS_PAGES as $slug => $page) {
			$children[] = [
				'label' => $page['label'],
				'url'   => home_url($page['path']),
				'slug'  => $slug,
			];
		}

		return [
			'label'    => 'Recursos',
			'children' => $children,
		];
	}

	private static function is_recursos_child_active(string $slug): bool {
		return self::current_page_slug() === $slug;
	}

	private static function nav_items(): array {
		if (is_single()) {
			$items = [
				self::back_nav_item(),
				self::home_nav_item(),
				self::recursos_nav_item(),
			];
		} elseif (self::is_front_page()) {
			$items = [
				self::section_nav_item('quienes-somos'),
				self::section_nav_item('distintivos'),
				self::recursos_nav_item(),
			];
		} else {
			$current_slug = self::current_page_slug();
			$items = [self::home_nav_item()];

			foreach (self::SECTION_PAGES as $slug => $_section) {
				if ($slug === $current_slug) {
					continue;
				}
				$items[] = self::section_nav_item($slug);
			}

			$items[] = self::recursos_nav_item();
		}

		$items = array_values(array_filter($items));

		return apply_filters('ibvp_header_nav_items', $items);
	}

	private static function render_submenu_chevron(): void {
		?>
		<svg class="ibvp-header__submenu-chevron" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
			<path fill="currentColor" d="M7.41 8.59 12 13.17l4.59-4.58L18 10l-6 6-6-6z"/>
		</svg>
		<?php
	}

	private static function render_nav_icon(string $icon): void {
		if ($icon === 'home') {
			?>
			<svg class="ibvp-header__link-icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<path fill="currentColor" d="M12 3 3 10.2V20a1 1 0 0 0 1 1h5v-6h6v6h5a1 1 0 0 0 1-1v-9.8L12 3zm8 16h-3v-6H7v6H4v-8.3l8-6.4 8 6.4V19z"/>
			</svg>
			<?php
			return;
		}

		if ($icon === 'back') {
			?>
			<svg class="ibvp-header__link-icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
			</svg>
			<?php
		}
	}

	public static function render(): void {
		if (self::$header_rendered || !self::should_render() || is_single()) {
			return;
		}

		self::output_header();
	}

	public static function output_header(): void {
		if (self::$header_rendered) {
			return;
		}

		self::$header_rendered = true;

		[$title_line_1, $title_line_2] = self::title_lines();
		$logo_url = self::logo_url();
		$home_url = home_url('/');
		$current_path = trailingslashit((string) wp_parse_url(home_url(add_query_arg([])), PHP_URL_PATH));

		?>
		<header class="ibvp-header" role="banner">
			<div class="ibvp-header__inner">
				<a class="ibvp-header__brand" href="<?php echo esc_url($home_url); ?>">
					<?php if ($logo_url !== '') : ?>
						<img
							class="ibvp-header__logo"
							src="<?php echo esc_url($logo_url); ?>"
							alt=""
							width="92"
							height="92"
							decoding="async"
						/>
					<?php endif; ?>
					<span class="ibvp-header__title">
						<span class="ibvp-header__title-line"><?php echo esc_html($title_line_1); ?></span>
						<?php if ($title_line_2 !== '') : ?>
							<span class="ibvp-header__title-line"><?php echo esc_html($title_line_2); ?></span>
						<?php endif; ?>
					</span>
				</a>

				<button
					type="button"
					class="ibvp-header__toggle"
					aria-expanded="false"
					aria-controls="ibvp-header-nav"
					aria-label="<?php esc_attr_e('Abrir menú', 'ibvp'); ?>"
				>
					<span class="ibvp-header__toggle-bar" aria-hidden="true"></span>
					<span class="ibvp-header__toggle-bar" aria-hidden="true"></span>
					<span class="ibvp-header__toggle-bar" aria-hidden="true"></span>
				</button>

				<nav id="ibvp-header-nav" class="ibvp-header__nav" aria-label="<?php esc_attr_e('Navegación principal', 'ibvp'); ?>">
					<ul class="ibvp-header__menu">
						<?php foreach (self::nav_items() as $item) : ?>
							<?php
							$label = (string) ($item['label'] ?? '');
							$children = $item['children'] ?? null;

							if ($label === '') {
								continue;
							}

							if (is_array($children) && $children !== []) {
								$active_child = false;
								foreach ($children as $child) {
									$child_slug = (string) ($child['slug'] ?? '');
									if ($child_slug !== '' && self::is_recursos_child_active($child_slug)) {
										$active_child = true;
										break;
									}
								}
								?>
								<li class="ibvp-header__menu-item ibvp-header__menu-item--has-submenu<?php echo $active_child ? ' is-active' : ''; ?>">
									<button
										type="button"
										class="ibvp-header__link ibvp-header__submenu-toggle"
										aria-expanded="false"
										aria-haspopup="true"
									>
										<span class="ibvp-header__link-label"><?php echo esc_html($label); ?></span>
										<?php self::render_submenu_chevron(); ?>
									</button>
									<ul class="ibvp-header__submenu" role="menu">
										<?php foreach ($children as $child) : ?>
											<?php
											$child_url = (string) ($child['url'] ?? '');
											$child_label = (string) ($child['label'] ?? '');
											$child_slug = (string) ($child['slug'] ?? '');
											if ($child_label === '' || $child_url === '') {
												continue;
											}
											$child_path = trailingslashit((string) wp_parse_url($child_url, PHP_URL_PATH));
											$is_current = $child_path === $current_path
												|| ($child_slug !== '' && self::is_recursos_child_active($child_slug));
											?>
											<li class="ibvp-header__submenu-item" role="none">
												<a
													class="ibvp-header__submenu-link"
													href="<?php echo esc_url($child_url); ?>"
													role="menuitem"
													<?php echo $is_current ? 'aria-current="page"' : ''; ?>
												>
													<?php echo esc_html($child_label); ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</li>
								<?php
								continue;
							}

							$url = (string) ($item['url'] ?? '');
							$icon = (string) ($item['icon'] ?? '');
							if ($url === '') {
								continue;
							}
							$item_path = trailingslashit((string) wp_parse_url($url, PHP_URL_PATH));
							$is_current = $item_path === $current_path;
							$link_class = 'ibvp-header__link';
							if ($icon !== '') {
								$link_class .= ' ibvp-header__link--has-icon';
							}
							?>
							<li class="ibvp-header__menu-item">
								<a
									class="<?php echo esc_attr($link_class); ?>"
									href="<?php echo esc_url($url); ?>"
									<?php echo $is_current ? 'aria-current="page"' : ''; ?>
								>
									<?php if ($icon !== '') : ?>
										<?php self::render_nav_icon($icon); ?>
									<?php endif; ?>
									<span class="ibvp-header__link-label"><?php echo esc_html($label); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			</div>
		</header>
		<?php
	}
}

IBVP_Site_Header::boot();
