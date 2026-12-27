<?php

declare(strict_types=1);

namespace Core;

final class Template
{
    /**
     * @var list<string>
     */
    public private(set) array $roots = [];

    /**
     * @var array<string, mixed>
     */
    public private(set) array $placeholders = [];

    public function __construct(public readonly string $path)
    {
        $this->includePath($path);
    }

    public function includePath(string $path, bool $first = false): self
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
