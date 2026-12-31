<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Language as LanguageValue;

readonly class ImageAsset
{
    final public function __construct(
        public string $filePath,
        public int $width,
        public int $height,
        public float $aspectRatio,
        public ?LanguageValue $iso639,
        public ?float $voteAverage,
        public ?int $voteCount,
        public ?string $fileType,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            filePath: Type::string($data['file_path']),
            width: Type::integer($data['width']),
            height: Type::integer($data['height']),
            aspectRatio: Type::number($data['aspect_ratio']),
            iso639: Type::language($data['iso_639_1'] ?? null, nullable: true),
            voteAverage: Type::number($data['vote_average'] ?? null, nullable: true),
            voteCount: Type::integer($data['vote_count'] ?? null, nullable: true),
            fileType: Type::string($data['file_type'] ?? null, nullable: true),
        );
    }
}
