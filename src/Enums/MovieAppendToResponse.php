<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum MovieAppendToResponse: string
{
    case VIDEOS = 'videos';
    case CREDITS = 'credits';
    case EXTERNAL_IDS = 'external_ids';
    case ALTERNATIVE_TITLES = 'alternative_titles';
}
