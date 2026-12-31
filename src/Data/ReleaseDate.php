<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\ReleaseType;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Language as LanguageValue;
use Carbon\CarbonImmutable;

readonly class ReleaseDate
{
    /**
     * @param  array<array-key, string>  $descriptors
     */
    final public function __construct(
        public string $certification,
        public ?LanguageValue $iso639,
        public ?string $note,
        public CarbonImmutable $releaseDate,
        public ReleaseType $type,
        public array $descriptors,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            certification: Type::string($data['certification']),
            iso639: Type::language($data['iso_639_1'] ?? null, nullable: true),
            note: Type::string($data['note'] ?? null, nullable: true),
            releaseDate: CarbonImmutable::parse(Type::string($data['release_date'])),
            type: ReleaseType::from(Type::integer($data['type'])),
            descriptors: Type::strings($data['descriptors'] ?? []),
        );
    }
}
