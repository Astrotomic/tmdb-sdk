<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Images\Logo;
use Astrotomic\Tmdb\Support\Payload;

readonly class Network
{
    final public function __construct(
        public int $id,
        public ?string $logoPath,
        public string $name,
        public string $originCountry,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Payload::integer($data['id']),
            logoPath: Payload::nullableString($data['logo_path']),
            name: Payload::string($data['name']),
            originCountry: Payload::string($data['origin_country']),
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
