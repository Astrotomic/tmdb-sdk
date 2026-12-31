<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class ApiStatus
{
    final public function __construct(
        public int $statusCode,
        public string $statusMessage,
        public ?bool $success,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            statusCode: Type::integer($data['status_code']),
            statusMessage: Type::string($data['status_message']),
            success: Type::boolean($data['success'] ?? null, nullable: true),
        );
    }
}
