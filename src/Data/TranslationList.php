<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class TranslationList
{
    /**
     * @param  array<int, Translation>  $translations
     */
    final public function __construct(
        public int $id,
        public array $translations,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            translations: array_map(Translation::fromArray(...), Type::rows($data['translations'] ?? null) ?? []),
        );
    }
}
