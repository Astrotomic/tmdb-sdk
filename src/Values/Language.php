<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Values;

use Astrotomic\ISO639\ISO639;
use Astrotomic\Tmdb\Support\Type;
use InvalidArgumentException;
use JsonSerializable;
use OutOfBoundsException;
use Stringable;

final readonly class Language implements JsonSerializable, Stringable
{
    private function __construct(
        public string $alpha2,
        public ?string $name,
        public ?string $alpha3T,
        public ?string $alpha3B,
    ) {}

    public static function from(string $value): self
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('Language code cannot be empty.');
        }

        return self::fromData((new ISO639)->find($value));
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
     * TMDB may return two-letter codes outside ISO 639-1 (for example xx).
     * Retain those codes without inventing ISO metadata.
     */
    public static function fromApi(string $value): self
    {
        $code = strtolower(trim($value));

        if (preg_match('/^[a-z]{2}$/D', $code) !== 1) {
            throw new InvalidArgumentException('Expected a two-letter language code.');
        }

        try {
            return self::fromData((new ISO639)->alpha2($code));
        } catch (OutOfBoundsException) {
            return new self($code, null, null, null);
        }
    }

    private static function fromData(array $data): self
    {
        return new self(
            Type::string($data[ISO639::KEY_639_1]),
            Type::string($data[ISO639::KEY_NAME]),
            Type::string($data[ISO639::KEY_639_2T]),
            Type::string($data[ISO639::KEY_639_2B]),
        );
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
