<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class PersonSummary
{
    /**
     * @param  array<int, MediaSummary>  $knownFor
     */
    final public function __construct(
        public int $id,
        public string $name,
        public ?string $originalName,
        public ?bool $adult,
        public ?int $gender,
        public ?string $knownForDepartment,
        public ?string $profilePath,
        public ?float $popularity,
        public array $knownFor,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            name: Type::string($data['name']),
            originalName: Type::string($data['original_name'] ?? null, nullable: true),
            adult: Type::boolean($data['adult'] ?? null, nullable: true),
            gender: Type::integer($data['gender'] ?? null, nullable: true),
            knownForDepartment: Type::string($data['known_for_department'] ?? null, nullable: true),
            profilePath: Type::string($data['profile_path'] ?? null, nullable: true),
            popularity: Type::number($data['popularity'] ?? null, nullable: true),
            knownFor: array_map(MediaSummary::fromArray(...), Type::rows($data['known_for'] ?? null) ?? []),
        );
    }
}
