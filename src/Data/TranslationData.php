<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class TranslationData
{
    final public function __construct(
        public ?string $title,
        public ?string $name,
        public ?string $overview,
        public ?string $homepage,
        public ?string $biography,
        public ?string $tagline,
        public ?int $runtime,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            title: Type::string($data['title'] ?? null, nullable: true),
            name: Type::string($data['name'] ?? null, nullable: true),
            overview: Type::string($data['overview'] ?? null, nullable: true),
            homepage: Type::string($data['homepage'] ?? null, nullable: true),
            biography: Type::string($data['biography'] ?? null, nullable: true),
            tagline: Type::string($data['tagline'] ?? null, nullable: true),
            runtime: Type::integer($data['runtime'] ?? null, nullable: true),
        );
    }
}
