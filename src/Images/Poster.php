<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Images;

use Astrotomic\Tmdb\Enums\PosterSize;

class Poster extends Image
{
    protected PosterSize $size = PosterSize::W780;

    public function size(PosterSize $size): static
    {
        $this->size = $size;

        return $this;
    }

    protected function sizeValue(): string
    {
        return $this->size->value;
    }

    public function width(): int
    {
        return $this->sizeWidth() ?? 2000;
    }

    public function height(): int
    {
        return (int) floor($this->width() / 2 * 3);
    }
}
