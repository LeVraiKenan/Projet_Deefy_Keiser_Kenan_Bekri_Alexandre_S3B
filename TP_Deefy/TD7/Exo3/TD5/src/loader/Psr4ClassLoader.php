<?php
namespace loader;

class Psr4ClassLoader {
    private string $prefix;
    private string $baseDir;

    public function __construct(string $prefix, string $baseDir) {
        $this->prefix = rtrim($prefix, '\\') . '\\';
        $this->baseDir = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    }

    public function loadClass(string $className): void {
        if (strpos($className, $this->prefix) !== 0) {
            return;
        }

        $relativeClass = substr($className, strlen($this->prefix));

        $file = $this->baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

        if (is_file($file)) {
            require_once $file;
        }
    }

    public function register(): void {
        spl_autoload_register([$this, 'loadClass']);
    }
}