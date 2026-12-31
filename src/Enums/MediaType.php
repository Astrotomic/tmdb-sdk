<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum MediaType: string
{
    case Movie = 'movie';
    case Tv = 'tv';
    case Person = 'person';
}
