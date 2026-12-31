<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum PersonAppendToResponse: string
{
    case CHANGES = 'changes';
    case COMBINED_CREDITS = 'combined_credits';
    case EXTERNAL_IDS = 'external_ids';
    case IMAGES = 'images';
    case MOVIE_CREDITS = 'movie_credits';
    case TAGGED_IMAGES = 'tagged_images';
    case TRANSLATIONS = 'translations';
    case TV_CREDITS = 'tv_credits';
}
