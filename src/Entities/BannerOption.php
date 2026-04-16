<?php

namespace CookieScript\Entities;

readonly class BannerOption
{
    public function __construct(
        public string $id,
        public string $name,
        public string $value,
        public ?string $description = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            value: (string) ($data['value'] ?? ''),
            description: $data['description'] ?? null,
        );
    }
}
