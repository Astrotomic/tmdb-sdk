<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Values;

use InvalidArgumentException;
use JsonSerializable;
use OutOfBoundsException;
use Stringable;

final readonly class Locale implements JsonSerializable, Stringable
{
    public function __construct(public Language $language, public ?Country $country = null) {}

    public static function from(string $value): self
    {
        if (preg_match('/^([a-zA-Z]{2})(?:[-_]([a-zA-Z]{2}))?$/D', trim($value), $matches) !== 1) {
            throw new InvalidArgumentException('Expected a language or language-country locale.');
        }

        return new self(Language::from($matches[1]), isset($matches[2]) ? Country::from($matches[2]) : null);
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

    public function code(): string
    {
        return $this->language->alpha2.($this->country === null ? '' : '-'.$this->country->alpha2);
    }

    public function equals(self $other): bool
    {
        return $this->code() === $other->code();
    }

    public function __toString(): string
    {
        return $this->code();
    }

    public function jsonSerialize(): string
    {
        return $this->code();
    }
}
