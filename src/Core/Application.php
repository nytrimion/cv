<?php

declare(strict_types=1);

namespace Core;

final readonly class Application
{
    public static function run(): void
    {
        $rootPath = dirname(__DIR__, 2);

        $config = new Config("{$rootPath}/config");
        $template = new Template("{$rootPath}/templates");
        $languages = new Selection($config->languages, 'fr');
        $positions = new Selection($config->positions);
        $contact = new Contact($languages, $config->contact);

        new Controller(
            $config,
            $template,
            $languages,
            $positions,
            $contact,
        )->handle();
    }
}
