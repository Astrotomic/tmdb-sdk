<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Images;

use Astrotomic\Tmdb\Enums\LogoSize;

class Logo extends Image
{
    protected LogoSize $size = LogoSize::W92;

    public function size(LogoSize $size): static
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
        return $this->sizeWidth() ?? 92;
    }

    public function height(): int
    {
        return $this->width();
    }
}
