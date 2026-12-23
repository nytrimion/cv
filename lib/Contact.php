<?php

declare(strict_types=1);

namespace lib;

final readonly class Contact
{
    private TranslatableInfos $infos;

    public function __construct(string $lang, array $config) {
        $this->infos = new TranslatableInfos($lang, $config);
    }

    public function __get(string $name): mixed
    {
        return $this->infos->$name;
    }
}
