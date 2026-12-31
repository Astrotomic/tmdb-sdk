<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class Region
{
    final public function __construct(
        public string $iso3166,
        public string $name,
        public string $englishName,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso3166: Type::string($data['iso_3166_1']),
            name: Type::string($data['native_name']),
            englishName: Type::string($data['english_name']),
        );
    }
}
