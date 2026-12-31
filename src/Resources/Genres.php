<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\GenreCollection;
use Astrotomic\Tmdb\Requests\Genres\GetMovieListRequest;
use Astrotomic\Tmdb\Requests\Genres\GetTvListRequest;
use Astrotomic\Tmdb\Support\Payload;
use Saloon\Http\BaseResource;

class Genres extends BaseResource
{
    public function getMovieList(): GenreCollection
    {
        return Payload::dto($this->connector->send(
            new GetMovieListRequest
        )->dto(), GenreCollection::class);
    }

    public function getTvList(): GenreCollection
    {
        return Payload::dto($this->connector->send(
            new GetTvListRequest
        )->dto(), GenreCollection::class);
    }
}
