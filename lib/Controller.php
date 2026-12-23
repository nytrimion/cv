<?php

declare(strict_types=1);

namespace lib;

final readonly class Controller
{
    private const string DEFAULT_LANGUAGE = 'fr';

    private string $templatesPath;
    private Template $template;
    private Configuration $config;

    public function __construct()
    {
        $rootPath = dirname(__DIR__);
        $this->templatesPath = "{$rootPath}/templates";
        $this->template = new Template($this->templatesPath);
        $this->config = new Configuration("{$rootPath}/config");
    }

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->template->render("form", [
                'languages' => $this->config->languages,
                'positions' => $this->config->positions,
                'titles' => $this->config->titles,
            ]);

            return;
        }

        $lang = $this->sanitizeInput('lang', self::DEFAULT_LANGUAGE);
        $position = $this->sanitizeInput('position');
        $title = $this->sanitizeInput('title');
        $customTitle = $this->sanitizeInput('custom-title');

        if (!in_array($lang, array_keys($this->config->languages))) {
            $lang = self::DEFAULT_LANGUAGE;
        }

        if (!array_key_exists($position, $this->config->positions)) {
            $position = array_key_first($this->config->positions);
        }

        if (!empty($customTitle)) {
            $title = $customTitle;
        }

        $this->template
            ->includeRoot("{$this->templatesPath}/positions/{$position}")
            ->render("cv-{$lang}", [
                'lang' => $lang,
                'title' => $title,
                'contact' => new Contact($lang, $this->config->contact),
            ]);
    }

    private function sanitizeInput(string $name, string $default = ''): string
    {
        $input = filter_input(INPUT_POST, $name) ?: $default;

        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}
