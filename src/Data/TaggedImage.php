<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class TaggedImage
{
    final public function __construct(
        public ?string $id,
        public ImageAsset $image,
        public ?string $mediaType,
        public ?MediaSummary $media,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::string($data['id'] ?? null, nullable: true),
            image: ImageAsset::fromArray($data),
            mediaType: Type::string($data['media_type'] ?? null, nullable: true),
            media: isset($data['media']) ? MediaSummary::fromArray(Type::arrayValue($data['media'])) : null,
        );
    }
}
