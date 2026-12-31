<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Language as LanguageValue;

readonly class MediaListSummary
{
    final public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
        public ?int $favoriteCount,
        public ?int $itemCount,
        public ?LanguageValue $iso639,
        public ?string $listType,
        public ?string $posterPath,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            name: Type::string($data['name']),
            description: Type::string($data['description'] ?? null, nullable: true),
            favoriteCount: Type::integer($data['favorite_count'] ?? null, nullable: true),
            itemCount: Type::integer($data['item_count'] ?? null, nullable: true),
            iso639: Type::language($data['iso_639_1'] ?? null, nullable: true),
            listType: Type::string($data['list_type'] ?? null, nullable: true),
            posterPath: Type::string($data['poster_path'] ?? null, nullable: true),
        );
    }
}
