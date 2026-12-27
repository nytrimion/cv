<?php

declare(strict_types=1);

namespace Core;

use Traversable;

final class Selection implements \IteratorAggregate
{
    public int|string|null $selected = null {
        set(int|string|null $selected) {
            if (array_key_exists($selected, $this->entries)) {
                $this->selected = $selected;
            }
        }
    }

    public mixed $entry {
        get => $this->entries[$this->selected] ?? null;
    }

    /**
     * @param array<string, mixed> $entries
     */
    public function __construct(
        private readonly array $entries,
        int|string|null $selected = null,
    ) {
        $this->selected = $selected;

        if ($this->selected === null) {
            $this->selected = array_key_first($this->entries);
        }
    }

    public function getIterator(): Traversable
    {
        return new \ArrayIterator($this->entries);
    }
}
