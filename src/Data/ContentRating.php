<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;

readonly class ContentRating
{
    /**
     * @param  array<array-key, string>  $descriptors
     */
    final public function __construct(
        public CountryValue $iso3166,
        public string $rating,
        public array $descriptors,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso3166: Type::country($data['iso_3166_1']),
            rating: Type::string($data['rating']),
            descriptors: Type::strings($data['descriptors'] ?? []),
        );
    }
}
