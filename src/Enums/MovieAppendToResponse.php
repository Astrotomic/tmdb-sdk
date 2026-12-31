<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum MovieAppendToResponse: string
{
    case VIDEOS = 'videos';
    case CREDITS = 'credits';
    case EXTERNAL_IDS = 'external_ids';
    case ALTERNATIVE_TITLES = 'alternative_titles';
    case ACCOUNT_STATES = 'account_states';
    case CHANGES = 'changes';
    case IMAGES = 'images';
    case KEYWORDS = 'keywords';
    case LISTS = 'lists';
    case RECOMMENDATIONS = 'recommendations';
    case RELEASE_DATES = 'release_dates';
    case REVIEWS = 'reviews';
    case SIMILAR = 'similar';
    case TRANSLATIONS = 'translations';
    case WATCH_PROVIDERS = 'watch/providers';
}
