<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Carbon\CarbonImmutable;

readonly class ChangeItem
{
    final public function __construct(
        public string $id,
        public string $action,
        public CarbonImmutable $time,
        public ?string $iso639,
        public ?string $iso3166,
        public mixed $value,
        public mixed $originalValue,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::string($data['id']),
            action: Type::string($data['action']),
            time: CarbonImmutable::parse(Type::string($data['time'])),
            iso639: Type::string($data['iso_639_1'] ?? null, nullable: true),
            iso3166: Type::string($data['iso_3166_1'] ?? null, nullable: true),
            value: $data['value'] ?? null,
            originalValue: $data['original_value'] ?? null,
        );
    }
}
