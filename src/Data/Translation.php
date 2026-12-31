<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;
use Astrotomic\Tmdb\Values\Language as LanguageValue;

readonly class Translation
{
    final public function __construct(
        public ?CountryValue $iso3166,
        public LanguageValue $iso639,
        public string $name,
        public string $englishName,
        public TranslationData $data,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso3166: Type::country($data['iso_3166_1'] ?? null, nullable: true),
            iso639: Type::language($data['iso_639_1']),
            name: Type::string($data['name']),
            englishName: Type::string($data['english_name']),
            data: TranslationData::fromArray(Type::arrayValue($data['data'])),
        );
    }
}
