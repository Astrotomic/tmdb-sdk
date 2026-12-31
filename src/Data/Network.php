<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Images\Logo;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;

readonly class Network
{
    final public function __construct(
        public int $id,
        public ?string $logoPath,
        public string $name,
        public ?CountryValue $originCountry,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            logoPath: Type::string($data['logo_path'], nullable: true),
            name: Type::string($data['name']),
            originCountry: Type::country($data['origin_country'] ?? null, nullable: true),
        );
    }

    public function logo(): Logo
    {
        return new Logo(
            $this->logoPath,
            $this->name
        );
    }
}
