<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class AggregateJob
{
    final public function __construct(
        public string $creditId,
        public string $job,
        public int $episodeCount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            creditId: Type::string($data['credit_id']),
            job: Type::string($data['job']),
            episodeCount: Type::integer($data['episode_count']),
        );
    }
}
