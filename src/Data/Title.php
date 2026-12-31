<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;

readonly class Title
{
    final public function __construct(
        public ?CountryValue $iso3166,
        public string $title,
        public ?string $type,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso3166: Type::country($data['iso_3166_1'] ?? null, nullable: true),
            title: Type::string($data['title']),
            type: Type::string($data['type'] ?? null, nullable: true),
        );
    }
}
