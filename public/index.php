<?php

declare(strict_types=1);

use Core\Application;

require __DIR__ . '/../src/Autoloader.php';

Autoloader::register();

new Application()->run();
//new Controller()->handle();
