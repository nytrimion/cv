<?php

declare(strict_types=1);

namespace lib;

final class Configuration
{
    private string $path;

    /**
     * @var array<string, array>
     */
    private array $entries = [];

    public function __construct(string $path) {
        $sanitized = rtrim($path, '/');

        if (!is_dir($sanitized)) {
            throw new \RuntimeException("Configuration path is not a directory: {$path}");
        }

        $this->path = $sanitized;
    }

    public function __get(string $name): array
    {
        $this->resolveEntry($name);

        return $this->entries[$name];
    }

    private function resolveEntry(string $name): void
    {
        if (array_key_exists($name, $this->entries)) {
            return;
        }

        $path = "{$this->path}/{$name}.php";

        if (!is_file($path)) {
            throw new \RuntimeException("Configuration entry \"{$name}\".");
        }

        $entry = require $path;

        if (!is_array($entry)) {
            throw new \RuntimeException("Configuration entry \"{$name}\" is not an array.");
        }

        $this->entries[$name] = require $path;
    }
}
