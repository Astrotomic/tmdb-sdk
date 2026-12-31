<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum LogoSize: string
{
    case W45 = 'w45';
    case W92 = 'w92';
    case W154 = 'w154';
    case W185 = 'w185';
    case W300 = 'w300';
    case W500 = 'w500';
    case Original = 'original';
}
