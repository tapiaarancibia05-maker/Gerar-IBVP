<?php
/**
 * One-shot patch: Brizy 2.7 Registry + Brizy Pro 2.4.36 (wildcard placeholders like NavItem).
 * Run on lab: php patch-brizy-registry.php
 */
$registry = '/var/www/html/wp-content/plugins/brizy/vendor/bagrinsergiu/content-placeholder/lib/Registry.php';
if (!is_file($registry)) {
    fwrite(STDERR, "Registry not found: $registry\n");
    exit(1);
}
$src = file_get_contents($registry);
if (strpos($src, 'wildcardPlaceholders') !== false) {
    echo "already patched\n";
    exit(0);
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
$new = <<<'PHP'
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
    fwrite(STDERR, "unexpected Registry.php content\n");
    exit(1);
}
$src = str_replace($old, $new, $src);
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
    fwrite(STDERR, "unexpected getPlaceholderSupportingName block\n");
    exit(1);
}
$src = str_replace($old2, $new2, $src);
file_put_contents($registry, $src);
echo "Registry patched OK\n";
