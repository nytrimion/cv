<?php

declare(strict_types=1);

namespace Core;

final readonly class Controller
{
    public function __construct(
        private Config $config,
        private Template $template,
        private Selection $languages,
        private Selection $positions,
        private Contact $contact,
    ) {}

    public function handle(): void
    {
        if (!$this->isSubmitted()) {
            $this->template->render('form', [
                'languages' => $this->languages,
                'positions' => $this->positions,
                'titles' => $this->config->titles,
            ]);

            return;
        }

        $this->languages->selected = $this->sanitizeInput('lang');
        $this->positions->selected = $this->sanitizeInput('position');

        $this->template
            ->includePath("{$this->template->path}/positions/{$this->positions->selected}", true)
            ->render("cv-{$this->languages->selected}", [
                'lang' => $this->languages->selected,
                'title' => $this->resolveTitle(),
                'contact' => $this->contact,
            ]);
    }

    private function resolveTitle(): string
    {
        $custom = $this->sanitizeInput('custom-title');

        return empty($custom)
            ? $this->sanitizeInput('title')
            : $custom;
    }

    private function isSubmitted(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    private function sanitizeInput(string $name, string $default = ''): string
    {
        $input = filter_input(INPUT_POST, $name) ?: $default;

        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}
