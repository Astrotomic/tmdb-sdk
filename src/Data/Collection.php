<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Type;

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
            id: Type::integer($data['id']),
            name: Type::string($data['name']),
            overview: Type::string($data['overview'] ?? null, nullable: true),
            posterPath: Type::string($data['poster_path'] ?? null, nullable: true),
            backdropPath: Type::string($data['backdrop_path'] ?? null, nullable: true),
            parts: MovieCollection::fromArray(Type::rows($data['parts'] ?? null)),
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
