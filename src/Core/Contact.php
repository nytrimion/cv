<?php

declare(strict_types=1);

namespace Core;

final readonly class Contact
{
    /**
     * @param array<string, mixed> $entries
     */
    public function __construct(
        private Selection $languages,
        private array $entries,
    ) {}

    public function __get(string $name): mixed
    {
        $entry = $this->entries[$name] ?? null;

        return $entry[$this->languages->selected] ?? $entry;
    }
}
