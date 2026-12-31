<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Payload;

readonly class Company
{
    final public function __construct(
        public int $id,
        public string $name,
        public ?string $originCountry,
        public ?string $logoPath,
        public ?string $description,
        public ?string $headquarters,
        public ?string $homepage,
        public ?self $parentCompany,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Payload::integer($data['id']),
            name: Payload::string($data['name']),
            originCountry: Payload::nullableString($data['origin_country']),
            logoPath: Payload::nullableString($data['logo_path']),
            description: Payload::nullableString($data['description'] ?? null),
            headquarters: Payload::nullableString($data['headquarters'] ?? null),
            homepage: Payload::nullableString($data['homepage'] ?? null),
            parentCompany: empty($data['parent_company']) ? null : self::fromArray(Payload::arrayValue($data['parent_company'])),
        );
    }
}
