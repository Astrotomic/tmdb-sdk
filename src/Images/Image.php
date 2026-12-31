<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Images;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\Support\Jsonable;
use JsonSerializable;
use Stringable;

abstract class Image implements Arrayable, Htmlable, Jsonable, JsonSerializable, Stringable
{
    final public function __construct(
        public readonly ?string $path,
        public readonly ?string $alt = null,
    ) {}

    abstract protected function sizeValue(): string;

    protected function sizeWidth(): ?int
    {
        $size = $this->sizeValue();

        return $size === 'original' ? null : (int) substr($size, 1);
    }

    abstract public function width(): int;

    abstract public function height(): int;

    public function url(): ?string
    {
        if (empty($this->path)) {
            return null;
        }

        return sprintf(
            '%s/%s/%s',
            'https://image.tmdb.org/t/p',
            $this->sizeValue(),
            ltrim($this->path, '/')
        );
    }

    public function fallback(): string
    {
        $text = urlencode($this->alt ?? $this->path ?? class_basename(static::class));

        return "https://via.placeholder.com/{$this->width()}x{$this->height()}/9ca3af/ffffff.jpg?text={$text}";
    }

    public function __toString(): string
    {
        return $this->url() ?? $this->fallback();
    }

    public function toHtml(): string
    {
        return <<<HTML
        <img src="{$this}" alt="{$this->alt}" loading="lazy" width="{$this->width()}" height="{$this->height()}"/>
        HTML;
    }

    public function toArray(): array
    {
        return [
            'path' => $this->path,
            'url' => $this->url(),
            'fallback_url' => $this->fallback(),
            'alt' => $this->alt,
            'size' => $this->sizeValue(),
            'width' => $this->width(),
            'height' => $this->height(),
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public function toJson($options = 0): string
    {
        return json_encode($this, JSON_THROW_ON_ERROR | $options);
    }
}
