<?php

declare(strict_types=1);

final class Autoloader
{
    private static bool $registered = false;

    public static function register(): void
    {
        if (self::$registered) {
            throw new \RuntimeException('Autoloader already registered.');
        }

        $fileFormat = dirname(__FILE__) . '/%s.php';

        spl_autoload_register(function ($class) use ($fileFormat): bool {
            $file = sprintf($fileFormat, str_replace('\\', DIRECTORY_SEPARATOR, $class));

            if (file_exists($file)) {
                require $file;
                return true;
            }

            return false;
        });
    }
}
