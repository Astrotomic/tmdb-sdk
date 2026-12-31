<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class ContentRating
{
    /**
     * @param  array<array-key, string>  $descriptors
     */
    final public function __construct(
        public string $iso3166,
        public string $rating,
        public array $descriptors,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso3166: Type::string($data['iso_3166_1']),
            rating: Type::string($data['rating']),
            descriptors: Type::strings($data['descriptors'] ?? []),
        );
    }
}
