<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class Video
{
    final public function __construct(
        public string $iso639,
        public string $iso3166,
        public string $name,
        public string $key,
        public string $site,
        public int $size,
        public string $type,
        public bool $official,
        public string $publishedAt,
        public string $id,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            iso639: Type::string($data['iso_639_1']),
            iso3166: Type::string($data['iso_3166_1']),
            name: Type::string($data['name']),
            key: Type::string($data['key']),
            site: Type::string($data['site']),
            size: Type::integer($data['size']),
            type: Type::string($data['type']),
            official: Type::boolean($data['official']),
            publishedAt: Type::string($data['published_at']),
            id: Type::string($data['id']),
        );
    }
}
