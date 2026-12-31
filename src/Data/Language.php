<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class Language
{
    final public function __construct(
        public string $iso639,
        public string $name,
        public string $englishName,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso639: Type::string($data['iso_639_1']),
            name: Type::string($data['name']),
            englishName: Type::string($data['english_name']),
        );
    }
}
