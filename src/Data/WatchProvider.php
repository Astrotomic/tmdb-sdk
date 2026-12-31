<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Images\Logo;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country;

readonly class WatchProvider
{
    /**
     * @param  array<string, int>  $displayPriorities
     */
    final public function __construct(
        public int $providerId,
        public string $providerName,
        public int $displayPriority,
        public string $logoPath,
        public array $displayPriorities = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            providerId: Type::integer($data['provider_id']),
            providerName: Type::string($data['provider_name']),
            displayPriority: Type::integer($data['display_priority']),
            logoPath: Type::string($data['logo_path']),
            displayPriorities: Type::countryPriorities($data['display_priorities'] ?? []),
        );
    }

    public function priorityFor(Country $country): ?int
    {
        return $this->displayPriorities[$country->alpha2] ?? null;
    }

    public function logo(): Logo
    {
        return new Logo(
            $this->logoPath,
            $this->providerName
        );
    }
}
