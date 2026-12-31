<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\Department;
use Astrotomic\Tmdb\Enums\Gender;
use Astrotomic\Tmdb\Enums\Job;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Payload;

readonly class PersonCredit
{
    final public function __construct(
        public ?bool $adult,
        public int $id,
        public ?Department $department,
        public ?Department $knownForDepartment,
        public string $creditId,
        public string $name,
        public string $originalName,
        public Gender $gender,
        public ?string $profilePath,
        public ?float $popularity,
        public ?int $castId,
        public ?string $character,
        public ?int $order,
        public ?Job $job,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            adult: Payload::nullableBoolean($data['adult'] ?? null),
            id: Payload::integer($data['id']),
            job: empty($data['job']) ? null : Job::from(Payload::enumValue($data['job'])),
            department: empty($data['department']) ? null : Department::from(Payload::enumValue($data['department'])),
            knownForDepartment: empty($data['known_for_department']) ? null : Department::from(Payload::enumValue($data['known_for_department'])),
            creditId: Payload::string($data['credit_id']),
            name: Payload::string($data['name']),
            originalName: Payload::string($data['original_name']),
            gender: Gender::from(Payload::enumValue($data['gender'])),
            profilePath: Payload::nullableString($data['profile_path']),
            popularity: Payload::nullableNumber($data['popularity'] ?? null),
            castId: Payload::nullableInteger($data['cast_id'] ?? null),
            character: Payload::nullableString($data['character'] ?? null),
            order: Payload::nullableInteger($data['order'] ?? null),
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
