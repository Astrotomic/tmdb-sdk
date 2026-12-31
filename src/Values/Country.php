<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Values;

use InvalidArgumentException;
use JsonSerializable;
use League\ISO3166\Exception\DomainException;
use League\ISO3166\Exception\OutOfBoundsException as CountryNotFound;
use League\ISO3166\ISO3166;
use OutOfBoundsException;
use Stringable;

final readonly class Country implements JsonSerializable, Stringable
{
    /**
     * @param  list<string>  $currencies
     */
    private function __construct(
        public string $alpha2,
        public ?string $name,
        public ?string $alpha3,
        public ?string $numeric,
        public array $currencies,
    ) {}

    public static function from(string $value): self
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('Country code cannot be empty.');
        }

        $iso = new ISO3166;
        foreach ([$iso->alpha2(...), $iso->alpha3(...), $iso->numeric(...), $iso->exactName(...)] as $lookup) {
            try {
                $data = $lookup($value);

                return new self($data['alpha2'], $data['name'], $data['alpha3'], $data['numeric'], array_values($data['currency']));
            } catch (DomainException|CountryNotFound) {
                continue;
            }
        }

        throw new OutOfBoundsException('Unknown country: '.$value);
    }

    public static function tryFrom(?string $value): ?self
    {
        if ($value === null) {
            return null;
        }

        try {
            return self::from($value);
        } catch (InvalidArgumentException|OutOfBoundsException) {
            return null;
        }
    }

    /**
     * Preserve two-letter codes supplied by TMDB, including historical or
     * nonstandard codes absent from the ISO dataset.
     */
    public static function fromApi(string $value): self
    {
        $code = strtoupper(trim($value));

        if (preg_match('/^[A-Z]{2}$/D', $code) !== 1) {
            throw new InvalidArgumentException('Expected a two-letter country code.');
        }

        try {
            $data = (new ISO3166)->alpha2($code);

            return new self($data['alpha2'], $data['name'], $data['alpha3'], $data['numeric'], array_values($data['currency']));
        } catch (CountryNotFound) {
            return new self($code, null, null, null, []);
        }
    }

    public function equals(self $other): bool
    {
        return $this->alpha2 === $other->alpha2;
    }

    public function __toString(): string
    {
        return $this->alpha2;
    }

    public function jsonSerialize(): string
    {
        return $this->alpha2;
    }
}
