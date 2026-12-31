<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class Translation
{
    final public function __construct(
        public string $iso3166,
        public string $iso639,
        public string $name,
        public string $englishName,
        public TranslationData $data,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso3166: Type::string($data['iso_3166_1']),
            iso639: Type::string($data['iso_639_1']),
            name: Type::string($data['name']),
            englishName: Type::string($data['english_name']),
            data: TranslationData::fromArray(Type::arrayValue($data['data'])),
        );
    }
}
