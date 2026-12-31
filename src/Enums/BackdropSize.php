<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum BackdropSize: string
{
    case W300 = 'w300';
    case W780 = 'w780';
    case W1280 = 'w1280';
    case Original = 'original';
}
