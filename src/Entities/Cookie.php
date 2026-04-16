<?php

namespace CookieScript\Entities;

readonly class Cookie
{
    public function __construct(
        public string $id,
        public string $name,
        public string $domain,
        public string $path,
        public string $expiration,
        public string $type,
        public ?string $description = null,
        public bool $manuallyAdded = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            name: (string) ($data['cookieKey'] ?? ''),
            domain: (string) ($data['domain'] ?? ''),
            path: (string) ($data['path'] ?? '/'),
            expiration: (string) ($data['expiration'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            description: $data['description'] ?? null,
            manuallyAdded: (bool) ($data['manuallyAdded'] ?? false),
        );
    }
}
