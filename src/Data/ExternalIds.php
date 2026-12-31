<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class ExternalIds
{
    final public function __construct(
        public int $id,
        public ?string $imdbId,
        public ?string $wikidataId,
        public ?string $facebookId,
        public ?string $instagramId,
        public ?string $twitterId,
        public ?int $tvdbId = null,
        public ?string $freebaseId = null,
        public ?string $freebaseMid = null,
        public ?int $tvrageId = null,
        public ?string $tiktokId = null,
        public ?string $youtubeId = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            imdbId: Type::string($data['imdb_id'] ?? null, nullable: true),
            wikidataId: Type::string($data['wikidata_id'] ?? null, nullable: true),
            facebookId: Type::string($data['facebook_id'] ?? null, nullable: true),
            instagramId: Type::string($data['instagram_id'] ?? null, nullable: true),
            twitterId: Type::string($data['twitter_id'] ?? null, nullable: true),
            tvdbId: Type::integer($data['tvdb_id'] ?? null, nullable: true),
            freebaseId: Type::string($data['freebase_id'] ?? null, nullable: true),
            freebaseMid: Type::string($data['freebase_mid'] ?? null, nullable: true),
            tvrageId: Type::integer($data['tvrage_id'] ?? null, nullable: true),
            tiktokId: Type::string($data['tiktok_id'] ?? null, nullable: true),
            youtubeId: Type::string($data['youtube_id'] ?? null, nullable: true),
        );
    }
}
