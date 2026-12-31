<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;

readonly class Company
{
    final public function __construct(
        public int $id,
        public string $name,
        public ?CountryValue $originCountry,
        public ?string $logoPath,
        public ?string $description,
        public ?string $headquarters,
        public ?string $homepage,
        public ?self $parentCompany,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            name: Type::string($data['name']),
            originCountry: Type::country($data['origin_country'] ?? null, nullable: true),
            logoPath: Type::string($data['logo_path'], nullable: true),
            description: Type::string($data['description'] ?? null, nullable: true),
            headquarters: Type::string($data['headquarters'] ?? null, nullable: true),
            homepage: Type::string($data['homepage'] ?? null, nullable: true),
            parentCompany: empty($data['parent_company']) ? null : self::fromArray(Type::arrayValue($data['parent_company'])),
        );
    }
}
