<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\WatchProviderCollection;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country;

readonly class CountryWatchProvider
{
    final public function __construct(
        public Country $country,
        public string $link,
        public WatchProviderCollection $rent,
        public WatchProviderCollection $buy,
        public WatchProviderCollection $flatrate,
        public WatchProviderCollection $free,
        public WatchProviderCollection $ads = new WatchProviderCollection,
    ) {}

    public static function fromArray(array $data, string $country): self
    {
        return new static(
            country: Country::fromApi($country),
            link: Type::string($data['link']),
            rent: WatchProviderCollection::fromArray(Type::rows($data['rent'] ?? null)),
            buy: WatchProviderCollection::fromArray(Type::rows($data['buy'] ?? null)),
            flatrate: WatchProviderCollection::fromArray(Type::rows($data['flatrate'] ?? null)),
            free: WatchProviderCollection::fromArray(Type::rows($data['free'] ?? null)),
            ads: WatchProviderCollection::fromArray(Type::rows($data['ads'] ?? null)),
        );
    }
}
