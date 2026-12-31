<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Language as LanguageValue;

readonly class Language
{
    final public function __construct(
        public LanguageValue $iso639,
        public string $name,
        public string $englishName,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso639: Type::language($data['iso_639_1']),
            name: Type::string($data['name']),
            englishName: Type::string($data['english_name']),
        );
    }
}
