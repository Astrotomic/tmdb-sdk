<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class ImageList
{
    /**
     * @param  array<int, ImageAsset>  $backdrops
     * @param  array<int, ImageAsset>  $posters
     * @param  array<int, ImageAsset>  $logos
     * @param  array<int, ImageAsset>  $profiles
     * @param  array<int, ImageAsset>  $stills
     */
    final public function __construct(
        public int $id,
        public array $backdrops,
        public array $posters,
        public array $logos,
        public array $profiles,
        public array $stills,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            backdrops: array_map(ImageAsset::fromArray(...), Type::rows($data['backdrops'] ?? null) ?? []),
            posters: array_map(ImageAsset::fromArray(...), Type::rows($data['posters'] ?? null) ?? []),
            logos: array_map(ImageAsset::fromArray(...), Type::rows($data['logos'] ?? null) ?? []),
            profiles: array_map(ImageAsset::fromArray(...), Type::rows($data['profiles'] ?? null) ?? []),
            stills: array_map(ImageAsset::fromArray(...), Type::rows($data['stills'] ?? null) ?? []),
        );
    }
}
