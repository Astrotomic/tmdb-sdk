<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Images;

use Astrotomic\Tmdb\Enums\BackdropSize;

class Backdrop extends Image
{
    protected BackdropSize $size = BackdropSize::W1280;

    public function size(BackdropSize $size): static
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
        return $this->sizeWidth() ?? 1920;
    }

    public function height(): int
    {
        return (int) floor($this->width() / 16 * 9);
    }
}
