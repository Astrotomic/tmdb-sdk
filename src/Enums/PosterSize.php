<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum PosterSize: string
{
    case W92 = 'w92';
    case W154 = 'w154';
    case W185 = 'w185';
    case W342 = 'w342';
    case W500 = 'w500';
    case W780 = 'w780';
    case Original = 'original';
}
