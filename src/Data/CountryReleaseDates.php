<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class CountryReleaseDates
{
    /**
     * @param  array<int, ReleaseDate>  $releaseDates
     */
    final public function __construct(
        public string $iso3166,
        public array $releaseDates,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso3166: Type::string($data['iso_3166_1']),
            releaseDates: array_map(ReleaseDate::fromArray(...), Type::rows($data['release_dates'] ?? null) ?? []),
        );
    }
}
