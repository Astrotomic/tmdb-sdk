<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\Department;
use Astrotomic\Tmdb\Enums\Gender;
use Astrotomic\Tmdb\Enums\Job;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Type;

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
            adult: Type::boolean($data['adult'] ?? null, nullable: true),
            id: Type::integer($data['id']),
            department: empty($data['department']) ? null : Department::from(Type::enumValue($data['department'])),
            knownForDepartment: empty($data['known_for_department']) ? null : Department::from(Type::enumValue($data['known_for_department'])),
            creditId: Type::string($data['credit_id']),
            name: Type::string($data['name']),
            originalName: Type::string($data['original_name']),
            gender: Gender::from(Type::enumValue($data['gender'])),
            profilePath: Type::string($data['profile_path'], nullable: true),
            popularity: Type::number($data['popularity'] ?? null, nullable: true),
            castId: Type::integer($data['cast_id'] ?? null, nullable: true),
            character: Type::string($data['character'] ?? null, nullable: true),
            order: Type::integer($data['order'] ?? null, nullable: true),
            job: empty($data['job']) ? null : Job::from(Type::enumValue($data['job'])),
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
