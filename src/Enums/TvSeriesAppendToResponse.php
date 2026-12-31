<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Enums;

enum TvSeriesAppendToResponse: string
{
    case ACCOUNT_STATES = 'account_states';
    case AGGREGATE_CREDITS = 'aggregate_credits';
    case ALTERNATIVE_TITLES = 'alternative_titles';
    case CHANGES = 'changes';
    case CONTENT_RATINGS = 'content_ratings';
    case CREDITS = 'credits';
    case EPISODE_GROUPS = 'episode_groups';
    case EXTERNAL_IDS = 'external_ids';
    case IMAGES = 'images';
    case KEYWORDS = 'keywords';
    case LISTS = 'lists';
    case RECOMMENDATIONS = 'recommendations';
    case REVIEWS = 'reviews';
    case SCREENED_THEATRICALLY = 'screened_theatrically';
    case SIMILAR = 'similar';
    case TRANSLATIONS = 'translations';
    case VIDEOS = 'videos';
    case WATCH_PROVIDERS = 'watch/providers';
}
