<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Support;

use Astrotomic\Tmdb\Values\Country;
use Astrotomic\Tmdb\Values\Language;
use TypeError;

/**
 * @internal
 */
final class Type
{
    /**
     * @return ($nullable is true ? int|null : int)
     */
    public static function integer(mixed $value, bool $nullable = false): ?int
    {
        if ($nullable && $value === null) {
            return null;
        }

        if (! is_int($value)) {
            throw new TypeError('Expected int, got '.get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return ($nullable is true ? string|null : string)
     */
    public static function string(mixed $value, bool $nullable = false): ?string
    {
        if ($nullable && $value === null) {
            return null;
        }

        if (! is_string($value)) {
            throw new TypeError('Expected string, got '.get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return ($nullable is true ? bool|null : bool)
     */
    public static function boolean(mixed $value, bool $nullable = false): ?bool
    {
        if ($nullable && $value === null) {
            return null;
        }

        if (! is_bool($value)) {
            throw new TypeError('Expected bool, got '.get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return ($nullable is true ? float|null : float)
     */
    public static function number(mixed $value, bool $nullable = false): ?float
    {
        if ($nullable && $value === null) {
            return null;
        }

        if (! is_float($value) && ! is_int($value)) {
            throw new TypeError('Expected float, got '.get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return ($nullable is true ? Country|null : Country)
     */
    public static function country(mixed $value, bool $nullable = false): ?Country
    {
        if ($nullable && ($value === null || (is_string($value) && trim($value) === ''))) {
            return null;
        }

        return Country::fromApi(self::string($value));
    }

    /**
     * @return array<array-key, Country>
     */
    public static function countries(mixed $value): array
    {
        return array_map(static fn (string $code): Country => Country::fromApi($code), self::strings($value));
    }

    /**
     * @return ($nullable is true ? Language|null : Language)
     */
    public static function language(mixed $value, bool $nullable = false): ?Language
    {
        if ($nullable && ($value === null || (is_string($value) && trim($value) === ''))) {
            return null;
        }

        return Language::fromApi(self::string($value));
    }

    /**
     * @return array<array-key, Language>
     */
    public static function languages(mixed $value): array
    {
        return array_map(static fn (string $code): Language => Language::fromApi($code), self::strings($value));
    }

    /**
     * @return array<string, int>
     */
    public static function countryPriorities(mixed $value): array
    {
        $priorities = [];
        foreach (self::arrayValue($value) as $key => $priority) {
            $country = self::country($key);
            $priorities[$country->alpha2] = self::integer($priority);
        }

        return $priorities;
    }

    public static function enumValue(mixed $value): int|string
    {
        if (! is_int($value) && ! is_string($value)) {
            throw new TypeError('Expected enum backing value, got '.get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return array<array-key, mixed>
     */
    public static function arrayValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new TypeError('Expected array, got '.get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return array<int, array<array-key, mixed>>|null
     */
    public static function rows(mixed $value): ?array
    {
        if ($value === null) {
            return null;
        }

        $rows = [];
        foreach (self::arrayValue($value) as $key => $row) {
            if (! is_int($key)) {
                throw new TypeError('Expected integer array key');
            }

            $rows[$key] = self::arrayValue($row);
        }

        return $rows;
    }

    /**
     * @return array<string, array<array-key, mixed>>|null
     */
    public static function countryRows(mixed $value): ?array
    {
        if ($value === null) {
            return null;
        }

        $rows = [];
        foreach (self::arrayValue($value) as $key => $row) {
            if (! is_string($key)) {
                throw new TypeError('Expected string country code');
            }

            $rows[$key] = self::arrayValue($row);
        }

        return $rows;
    }

    /**
     * @return array<array-key, string>
     */
    public static function strings(mixed $value): array
    {
        return array_map(self::string(...), self::arrayValue($value));
    }

    /**
     * @return array<array-key, int>
     */
    public static function integers(mixed $value): array
    {
        return array_map(self::integer(...), self::arrayValue($value));
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $class
     * @return T
     */
    public static function dto(mixed $value, string $class): object
    {
        if (! $value instanceof $class) {
            throw new TypeError('Expected '.$class.', got '.get_debug_type($value));
        }

        return $value;
    }
}
