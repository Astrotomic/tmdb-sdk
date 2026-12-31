<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum ReleaseType: int
{
    case PREMIERE = 1;
    case THEATRICAL_LIMITED = 2;
    case THEATRICAL = 3;
    case DIGITAL = 4;
    case PHYSICAL = 5;
    case TV = 6;
}
