<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Immutable SEO metadata for a page. Every public view receives one.
 */
final readonly class Seo
{
    /**
     * @param  array<int, array<string, mixed>>  $jsonLd  Additional structured-data graphs.
     */
    public function __construct(
        public string $title,
        public string $description,
        public ?string $canonical = null,
        public ?string $image = null,
        public string $type = 'website',
        public bool $noindex = false,
        public array $jsonLd = [],
    ) {}

    public static function make(string $title, string $description, ?string $image = null): self
    {
        return new self(title: $title, description: $description, image: $image);
    }

    public function fullTitle(): string
    {
        $brand = config('company.short_legal_name');

        return str_contains($this->title, 'RAVHOLD') ? $this->title : "{$this->title} — {$brand}";
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?? url()->current();
    }

    public function imageUrl(): string
    {
        return asset($this->image ?? 'branding/social/ravhold-og-default.jpg');
    }

    public function withCanonical(string $url): self
    {
        return new self($this->title, $this->description, $url, $this->image, $this->type, $this->noindex, $this->jsonLd);
    }

    public function withType(string $type): self
    {
        return new self($this->title, $this->description, $this->canonical, $this->image, $type, $this->noindex, $this->jsonLd);
    }

    public function noindex(): self
    {
        return new self($this->title, $this->description, $this->canonical, $this->image, $this->type, true, $this->jsonLd);
    }

    /**
     * @param  array<string, mixed>  $graph
     */
    public function withJsonLd(array $graph): self
    {
        return new self($this->title, $this->description, $this->canonical, $this->image, $this->type, $this->noindex, [...$this->jsonLd, $graph]);
    }
}
