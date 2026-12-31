# TMDB SDK

[![Latest Version](http://img.shields.io/packagist/v/astrotomic/tmdb-sdk.svg?label=Release&style=for-the-badge)](https://packagist.org/packages/astrotomic/tmdb-sdk)
[![MIT License](https://img.shields.io/github/license/Astrotomic/tmdb-sdk.svg?label=License&color=blue&style=for-the-badge)](https://github.com/Astrotomic/tmdb-sdk/blob/master/LICENSE)
[![Offset Earth](https://img.shields.io/badge/Treeware-%F0%9F%8C%B3-green?style=for-the-badge)](https://forest.astrotomic.info)
[![Larabelles](https://img.shields.io/badge/Larabelles-%F0%9F%A6%84-lightpink?style=for-the-badge)](https://larabelles.com)

[![Total Downloads](https://img.shields.io/packagist/dt/astrotomic/tmdb-sdk.svg?label=Downloads&style=flat-square)](https://packagist.org/packages/astrotomic/tmdb-sdk)

## Installation

```bash
composer require astrotomic/tmdb-sdk
```

## Usage

```php
use Astrotomic\Tmdb\TMDB;

$tmdb = new TMDB($token);
```

### Image sizes

Image sizes are represented by image-specific enums, using the exact TMDB URL values.

```php
use Astrotomic\Tmdb\Enums\BackdropSize;
use Astrotomic\Tmdb\Enums\PosterSize;

$movie = $tmdb->movies()->getDetails(550);

$movie->poster()->size(PosterSize::W500)->url();
$movie->backdrop()->size(BackdropSize::Original)->url();
```

### Appending movie details

Fetch supported movie subresources in a single request using typed append options:

```php
use Astrotomic\Tmdb\Enums\MovieAppendToResponse;

$movie = $tmdb->movies()->getDetails(
    550,
    MovieAppendToResponse::VIDEOS,
    MovieAppendToResponse::CREDITS,
    MovieAppendToResponse::EXTERNAL_IDS,
    MovieAppendToResponse::ALTERNATIVE_TITLES,
);

$movie->videos;
$movie->credits;
$movie->externalIds;
$movie->alternativeTitles;
```

Unrequested subresources are `null`; requested empty lists are empty collections or arrays.
