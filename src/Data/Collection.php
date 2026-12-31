<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Payload;

readonly class Collection
{
    final public function __construct(
        public int $id,
        public string $name,
        public ?string $overview,
        public ?string $posterPath,
        public ?string $backdropPath,
        public MovieCollection $parts,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Payload::integer($data['id']),
            name: Payload::string($data['name']),
            overview: Payload::nullableString($data['overview'] ?? null),
            posterPath: Payload::nullableString($data['poster_path'] ?? null),
            backdropPath: Payload::nullableString($data['backdrop_path'] ?? null),
            parts: MovieCollection::fromArray(Payload::rows($data['parts'] ?? null)),
        );
    }

    public function poster(): Poster
    {
        return new Poster(
            $this->posterPath,
            $this->name
        );
    }

    public function backdrop(): Backdrop
    {
        return new Backdrop(
            $this->backdropPath,
            $this->name
        );
    }
}
