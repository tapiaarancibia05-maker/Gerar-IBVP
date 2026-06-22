<?php
/**
 * Parche Brizy 2.7.24 + Brizy Pro 2.4.36 — Iglesia Bíblica de Valparaíso
 *
 * Uso (solo línea de comandos):
 *   cd /home4/iglesi22/public_html
 *   php patch-brizy-ibvp.php
 *
 * Eliminar este archivo después de ejecutarlo.
 */
if (PHP_SAPI !== 'cli' && !defined('IBVP_WEB_DEPLOY')) {
	http_response_code(403);
	exit('CLI only');
}

if (!defined('STDERR')) {
	define('STDERR', fopen('php://output', 'w'));
}

$wpRoot = __DIR__;
if (!is_file($wpRoot . '/wp-load.php')) {
	fwrite(STDERR, "Coloca este script en la raíz de WordPress (donde está wp-load.php).\n");
	exit(1);
}

/** Páginas Brizy: ID => ['label' => slug, 'safe_save' => bool] */
const IBVP_BRIZY_PAGES = [
	4068 => ['label' => 'quienes-somos', 'safe_save' => true],
	5673 => ['label' => 'distintivos', 'safe_save' => false],
	2105 => ['label' => 'sermones', 'safe_save' => true],
	5711 => ['label' => 'articulos', 'safe_save' => true],
];

$files = [
	'pro-main' => $wpRoot . '/wp-content/plugins/brizy-pro/main.php',
	'pro-loop' => $wpRoot . '/wp-content/plugins/brizy-pro/content/placeholders/post-loop.php',
	'registry' => $wpRoot . '/wp-content/plugins/brizy/vendor/bagrinsergiu/content-placeholder/lib/Registry.php',
];

foreach ($files as $label => $path) {
	if (!is_file($path)) {
		fwrite(STDERR, "Falta archivo ($label): $path\n");
		exit(1);
	}
}

function patchPlaceholderProvider(string $path): bool
{
	$src = file_get_contents($path);
	$new = str_replace(
		'new Brizy_Content_PlaceholderProvider($context)',
		'Brizy_Content_PlaceholderProvider::getInstance($context)',
		$src,
		$count
	);
	if ($count === 0 && strpos($src, '::getInstance($context)') === false) {
		fwrite(STDERR, "No se encontró el patrón en $path\n");
		return false;
	}
	if ($new !== $src) {
		file_put_contents($path, $new);
		echo "OK PlaceholderProvider: $path\n";
	} else {
		echo "SKIP (ya parcheado): $path\n";
	}
	return true;
}

function patchRegistry(string $path): bool
{
	$src = file_get_contents($path);
	if (strpos($src, 'wildcardPlaceholders') !== false) {
		echo "SKIP Registry (ya parcheado): $path\n";
		return true;
	}

	$old = <<<'PHP'
    private $placeholderCallbacks = [];
    private $placeholderInstanceCache = [];

    /**
     * @param PlaceholderInterface $instance
     * @param string $label
     * @param string $placeholderName
     * @param string $groupName
     *
     * @return mixed|void
     * @deprecated
     */
    public function registerPlaceholder(PlaceholderInterface $instance)
    {
        $this->registerPlaceholderName($instance->getPlaceholder(), function () use ($instance) {
            return $instance;
        });
    }
PHP;

	$replacement = <<<'PHP'
    private $placeholderCallbacks = [];
    private $placeholderInstanceCache = [];
    /** @var PlaceholderInterface[] */
    private $wildcardPlaceholders = [];

    /**
     * @param PlaceholderInterface $instance
     * @param string $label
     * @param string $placeholderName
     * @param string $groupName
     *
     * @return mixed|void
     * @deprecated
     */
    public function registerPlaceholder(PlaceholderInterface $instance)
    {
        $name = $instance->getPlaceholder();
        if (!is_string($name) || $name === '') {
            if (method_exists($instance, 'support')) {
                $this->wildcardPlaceholders[] = $instance;
            }
            return;
        }
        $this->registerPlaceholderName($name, function () use ($instance) {
            return $instance;
        });
    }
PHP;

	if (strpos($src, $old) === false) {
		$old_prod = <<<'PHP'
    /**
     * @var array <string, callable> List of placeholder class names and their factories
     */
    private $placeholderCallbacks = [];
    private $placeholderInstanceCache = [];

    /**
     * @param PlaceholderInterface $instance
     * @param string $label
     * @param string $placeholderName
     * @param string $groupName
     *
     * @return mixed|void
     * @deprecated
     */
    public function registerPlaceholder(PlaceholderInterface $instance)
    {
        $this->registerPlaceholderName($instance->getPlaceholder(), function () use ($instance) {
            return $instance;
        });
    }
PHP;

		$replacement_prod = <<<'PHP'
    /**
     * @var array <string, callable> List of placeholder class names and their factories
     */
    private $placeholderCallbacks = [];
    private $placeholderInstanceCache = [];
    /** @var PlaceholderInterface[] */
    private $wildcardPlaceholders = [];

    /**
     * @param PlaceholderInterface $instance
     * @param string $label
     * @param string $placeholderName
     * @param string $groupName
     *
     * @return mixed|void
     * @deprecated
     */
    public function registerPlaceholder(PlaceholderInterface $instance)
    {
        $name = $instance->getPlaceholder();
        if (!is_string($name) || $name === '') {
            if (method_exists($instance, 'support')) {
                $this->wildcardPlaceholders[] = $instance;
            }
            return;
        }
        $this->registerPlaceholderName($name, function () use ($instance) {
            return $instance;
        });
    }
PHP;

		if (strpos($src, $old_prod) !== false) {
			$src = str_replace($old_prod, $replacement_prod, $src);
		} else {
			fwrite(STDERR, "Registry.php tiene formato distinto al esperado. Edita manualmente o sube el archivo del backup parcheado.\n");
			return false;
		}
	} else {
		$src = str_replace($old, $replacement, $src);
	}

	$old2 = <<<'PHP'
        if (isset($this->placeholderCallbacks[$aname])) {
            $factory = $this->placeholderCallbacks[$aname];
            return $this->placeholderInstanceCache[$aname] = $factory($aname);
        }

        return null;
    }
PHP;

	$new2 = <<<'PHP'
        if (isset($this->placeholderCallbacks[$aname])) {
            $factory = $this->placeholderCallbacks[$aname];
            return $this->placeholderInstanceCache[$aname] = $factory($aname);
        }

        foreach ($this->wildcardPlaceholders as $placeholder) {
            if ($placeholder->support($aname)) {
                return $placeholder;
            }
        }

        return null;
    }
PHP;

	if (strpos($src, $old2) === false) {
		fwrite(STDERR, "Registry.php: bloque getPlaceholderSupportingName no coincide.\n");
		return false;
	}
	$src = str_replace($old2, $new2, $src);
	file_put_contents($path, $src);
	echo "OK Registry: $path\n";
	return true;
}

function ibvp_sync_brizy_version_meta(int $page_id): void
{
	update_post_meta($page_id, 'brizy-need-compile', '0');
	update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);
	update_post_meta($page_id, 'brizy-post-editor-version', BRIZY_EDITOR_VERSION);
	update_post_meta($page_id, 'brizy-post-plugin-version', BRIZY_VERSION);
	if (defined('BRIZY_PRO_VERSION')) {
		update_post_meta($page_id, 'brizy-post-pro-plugin-version', BRIZY_PRO_VERSION);
	}
}

function ibvp_compile_brizy_page(int $page_id, array $config): void
{
	$label = $config['label'];
	$safe_save = $config['safe_save'];

	if (!$safe_save) {
		echo "SKIP recompile página $page_id ($label) — mu-plugins corrigen en runtime; savePost() corrompe meta.\n";
		ibvp_sync_brizy_version_meta($page_id);
		return;
	}

	try {
		update_post_meta($page_id, Brizy_Editor_Post::BRIZY_POST_NEEDS_COMPILE_KEY, 1);
		$post = Brizy_Editor_Post::get($page_id);
		$post->compile_page();
		$post->savePost();
		echo "Recompilada página ID $page_id ($label)\n";
	} catch (Throwable $e) {
		echo "Error página $page_id ($label): {$e->getMessage()}\n";
	}
}

echo "=== Parche Brizy IBVP ===\n";
$ok = patchPlaceholderProvider($files['pro-main'])
	&& patchPlaceholderProvider($files['pro-loop'])
	&& patchRegistry($files['registry']);

if (!$ok) {
	exit(1);
}

echo "\n=== Activar plugins y recompilar páginas ===\n";
define('WP_USE_THEMES', false);
require $wpRoot . '/wp-load.php';

$active = get_option('active_plugins', []);
$need = ['brizy/brizy.php', 'brizy-pro/brizy-pro.php'];
$changed = false;
foreach ($need as $plugin) {
	if (!in_array($plugin, $active, true)) {
		$active[] = $plugin;
		$changed = true;
	}
}
if ($changed) {
	update_option('active_plugins', array_values(array_unique($active)));
	echo "Plugins activados: brizy + brizy-pro\n";
} else {
	echo "Plugins ya activos\n";
}

if (class_exists('Brizy_Editor_Post')) {
	foreach (IBVP_BRIZY_PAGES as $id => $config) {
		ibvp_compile_brizy_page($id, $config);
	}
} else {
	echo "AVISO: Brizy_Editor_Post no cargó; recompila desde wp-admin si hace falta.\n";
}

echo "\nListo. Verifica:\n";
echo "  https://iglesiabiblicadevalparaiso.org/quienes-somos/\n";
echo "  https://iglesiabiblicadevalparaiso.org/distintivos/\n";
echo "  https://iglesiabiblicadevalparaiso.org/articulos/\n";
echo "  https://iglesiabiblicadevalparaiso.org/sermones/\n";
echo "\nElimina este script: rm patch-brizy-ibvp.php\n";
