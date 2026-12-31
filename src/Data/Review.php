<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Carbon\CarbonImmutable;

readonly class Review
{
    final public function __construct(
        public string $id,
        public string $author,
        public ReviewAuthor $authorDetails,
        public string $content,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
        public string $url,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::string($data['id']),
            author: Type::string($data['author']),
            authorDetails: ReviewAuthor::fromArray(Type::arrayValue($data['author_details'])),
            content: Type::string($data['content']),
            createdAt: empty($data['created_at']) ? null : CarbonImmutable::parse(Type::string($data['created_at'])),
            updatedAt: empty($data['updated_at']) ? null : CarbonImmutable::parse(Type::string($data['updated_at'])),
            url: Type::string($data['url']),
        );
    }
}
