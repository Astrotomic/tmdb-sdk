<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class AlternativeName
{
    final public function __construct(
        public string $name,
        public ?string $type,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            name: Type::string($data['name']),
            type: Type::string($data['type'] ?? null, nullable: true),
        );
    }
}
