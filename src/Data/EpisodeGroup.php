<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class EpisodeGroup
{
    final public function __construct(
        public string $id,
        public string $name,
        public string $description,
        public int $episodeCount,
        public int $groupCount,
        public int $type,
        public ?Network $network,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::string($data['id']),
            name: Type::string($data['name']),
            description: Type::string($data['description']),
            episodeCount: Type::integer($data['episode_count']),
            groupCount: Type::integer($data['group_count']),
            type: Type::integer($data['type']),
            network: isset($data['network']) ? Network::fromArray(Type::arrayValue($data['network'])) : null,
        );
    }
}
