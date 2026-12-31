<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\WatchProviderCollection;
use Astrotomic\Tmdb\Support\Payload;

readonly class CountryWatchProvider
{
    final public function __construct(
        public string $country,
        public string $link,
        public WatchProviderCollection $rent,
        public WatchProviderCollection $buy,
        public WatchProviderCollection $flatrate,
        public WatchProviderCollection $free,
    ) {}

    public static function fromArray(array $data, string $country): self
    {
        return new static(
            country: $country,
            link: Payload::string($data['link']),
            rent: WatchProviderCollection::fromArray(Payload::rows($data['rent'] ?? null)),
            buy: WatchProviderCollection::fromArray(Payload::rows($data['buy'] ?? null)),
            flatrate: WatchProviderCollection::fromArray(Payload::rows($data['flatrate'] ?? null)),
            free: WatchProviderCollection::fromArray(Payload::rows($data['free'] ?? null)),
        );
    }
}
