<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\Department;
use Astrotomic\Tmdb\Enums\Gender;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Type;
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
            adult: Type::boolean($data['adult']),
            alsoKnownAs: Type::strings($data['also_known_as'] ?? []),
            biography: Type::string($data['biography'] ?? null, nullable: true),
            birthday: empty($data['birthday']) ? null : CarbonImmutable::parse(Type::string($data['birthday'])),
            deathday: empty($data['deathday']) ? null : CarbonImmutable::parse(Type::string($data['deathday'])),
            gender: Gender::from(Type::enumValue($data['gender'])),
            homepage: Type::string($data['homepage'] ?? null, nullable: true),
            id: Type::integer($data['id']),
            imdbId: Type::string($data['imdb_id'] ?? null, nullable: true),
            knownForDepartment: Department::from(Type::enumValue($data['known_for_department'])),
            name: Type::string($data['name']),
            placeOfBirth: Type::string($data['place_of_birth'] ?? null, nullable: true),
            popularity: Type::number($data['popularity']),
            profilePath: Type::string($data['profile_path'], nullable: true),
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
