<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class MediaCredit
{
    final public function __construct(
        public MediaSummary $media,
        public string $creditId,
        public ?string $character,
        public ?string $job,
        public ?string $department,
        public ?int $order,
        public ?int $castId,
        public ?int $episodeCount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            media: MediaSummary::fromArray($data),
            creditId: Type::string($data['credit_id']),
            character: Type::string($data['character'] ?? null, nullable: true),
            job: Type::string($data['job'] ?? null, nullable: true),
            department: Type::string($data['department'] ?? null, nullable: true),
            order: Type::integer($data['order'] ?? null, nullable: true),
            castId: Type::integer($data['cast_id'] ?? null, nullable: true),
            episodeCount: Type::integer($data['episode_count'] ?? null, nullable: true),
        );
    }
}
