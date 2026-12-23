<?php

declare(strict_types=1);

namespace lib;

final class Template
{
    /**
     * @var list<string>
     */
    private array $roots = [];

    /**
     * @var array<string, mixed>
     */
    private array $placeholders = [];

    public function __construct(string $path)
    {
        $this->includeRoot($path);
    }

    public function includeRoot(string $path, bool $first = true): self
    {
        $sanitized = rtrim($path, '/');

        if (!is_dir($sanitized)) {
            throw new \RuntimeException("Templates path is not a directory: {$path}");
        }

        $this->roots = $first
            ? [$sanitized, ...$this->roots]
            : [...$this->roots, $sanitized];

        return $this;
    }

    public function render(string $template, array $placeholders = []): void
    {
        $previousPlaceholders = $this->placeholders;
        $this->placeholders += $placeholders;
        extract($this->placeholders);

        require $this->resolveTemplatePath($template);

        $this->placeholders = $previousPlaceholders;
    }

    private function resolveTemplatePath(string $template): string
    {
        foreach ($this->roots as $root) {
            $path = "{$root}/{$template}.php";

            if (is_file($path)) {
                return $path;
            }
        }

        throw new \RuntimeException("Template \"{$template}\" not found.");
    }
}
