<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\Department;
use Astrotomic\Tmdb\Enums\Gender;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Payload;
use Carbon\CarbonImmutable;

readonly class Person
{
    /**
     * @param  array<array-key, string>  $alsoKnownAs
     */
    final public function __construct(
        public bool $adult,
        public array $alsoKnownAs,
        public ?string $biography,
        public ?CarbonImmutable $birthday,
        public ?CarbonImmutable $deathday,
        public Gender $gender,
        public ?string $homepage,
        public int $id,
        public ?string $imdbId,
        public Department $knownForDepartment,
        public string $name,
        public ?string $placeOfBirth,
        public float $popularity,
        public ?string $profilePath,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            adult: Payload::boolean($data['adult']),
            alsoKnownAs: Payload::strings($data['also_known_as'] ?? []),
            biography: Payload::nullableString($data['biography'] ?? null),
            birthday: empty($data['birthday']) ? null : CarbonImmutable::parse(Payload::string($data['birthday'])),
            deathday: empty($data['deathday']) ? null : CarbonImmutable::parse(Payload::string($data['deathday'])),
            gender: Gender::from(Payload::enumValue($data['gender'])),
            homepage: Payload::nullableString($data['homepage'] ?? null),
            id: Payload::integer($data['id']),
            imdbId: Payload::nullableString($data['imdb_id'] ?? null),
            knownForDepartment: Department::from(Payload::enumValue($data['known_for_department'])),
            name: Payload::string($data['name']),
            placeOfBirth: Payload::nullableString($data['place_of_birth'] ?? null),
            popularity: Payload::number($data['popularity']),
            profilePath: Payload::nullableString($data['profile_path']),
        );
    }

    public function profile(): Poster
    {
        return new Poster(
            $this->profilePath,
            $this->name
        );
    }
}
