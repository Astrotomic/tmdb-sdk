<?php

namespace Tests\Feature\Images;

use Astrotomic\Tmdb\Enums\BackdropSize;
use Astrotomic\Tmdb\Enums\LogoSize;
use Astrotomic\Tmdb\Enums\PosterSize;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Logo;
use Astrotomic\Tmdb\Images\Poster;
use PHPUnit\Framework\TestCase;

final class ImageSizeTest extends TestCase
{
    public function test_poster_sizes(): void
    {
        $poster = new Poster('/poster.jpg');

        self::assertSame('https://image.tmdb.org/t/p/w780/poster.jpg', $poster->url());
        self::assertSame(780, $poster->width());
        self::assertSame(1170, $poster->height());

        self::assertSame($poster, $poster->size(PosterSize::W500));
        self::assertSame('https://image.tmdb.org/t/p/w500/poster.jpg', $poster->url());
        self::assertSame(500, $poster->width());
        self::assertSame(750, $poster->height());
        self::assertSame('w500', $poster->toArray()['size']);

        $poster->size(PosterSize::Original);

        self::assertSame('https://image.tmdb.org/t/p/original/poster.jpg', $poster->url());
        self::assertSame(2000, $poster->width());
        self::assertSame(3000, $poster->height());
        self::assertSame('original', $poster->toArray()['size']);
    }

    public function test_backdrop_sizes(): void
    {
        $backdrop = new Backdrop('/backdrop.jpg');

        self::assertSame('https://image.tmdb.org/t/p/w1280/backdrop.jpg', $backdrop->url());
        self::assertSame(1280, $backdrop->width());
        self::assertSame(720, $backdrop->height());

        self::assertSame($backdrop, $backdrop->size(BackdropSize::W300));
        self::assertSame('https://image.tmdb.org/t/p/w300/backdrop.jpg', $backdrop->url());
        self::assertSame(300, $backdrop->width());
        self::assertSame(168, $backdrop->height());

        $backdrop->size(BackdropSize::Original);

        self::assertSame('https://image.tmdb.org/t/p/original/backdrop.jpg', $backdrop->url());
        self::assertSame(1920, $backdrop->width());
        self::assertSame(1080, $backdrop->height());
    }

    public function test_logo_sizes(): void
    {
        $logo = new Logo('/logo.png');

        self::assertSame('https://image.tmdb.org/t/p/w92/logo.png', $logo->url());
        self::assertSame(92, $logo->width());
        self::assertSame(92, $logo->height());

        self::assertSame($logo, $logo->size(LogoSize::W500));
        self::assertSame('https://image.tmdb.org/t/p/w500/logo.png', $logo->url());
        self::assertSame(500, $logo->width());
        self::assertSame(500, $logo->height());

        $logo->size(LogoSize::Original);

        self::assertSame('https://image.tmdb.org/t/p/original/logo.png', $logo->url());
        self::assertSame(92, $logo->width());
        self::assertSame(92, $logo->height());
    }

    public function test_missing_image_preserves_fallback(): void
    {
        $poster = new Poster(null, 'Movie');
        $poster->size(PosterSize::W92);

        self::assertNull($poster->url());
        self::assertSame($poster->fallback(), (string) $poster);
        self::assertStringContainsString('/92x138/', $poster->fallback());
    }
}
