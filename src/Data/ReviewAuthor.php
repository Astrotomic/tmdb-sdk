<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class ReviewAuthor
{
    final public function __construct(
        public string $name,
        public string $username,
        public ?string $avatarPath,
        public ?float $rating,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            name: Type::string($data['name']),
            username: Type::string($data['username']),
            avatarPath: Type::string($data['avatar_path'] ?? null, nullable: true),
            rating: Type::number($data['rating'] ?? null, nullable: true),
        );
    }
}
