<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class Change
{
    /**
     * @param  array<int, ChangeItem>  $items
     */
    final public function __construct(
        public string $key,
        public array $items,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            key: Type::string($data['key']),
            items: array_map(ChangeItem::fromArray(...), Type::rows($data['items'] ?? null) ?? []),
        );
    }
}
