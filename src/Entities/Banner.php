<?php

namespace CookieScript\Entities;

readonly class Banner
{
    public function __construct(
        public string $id,
        public string $domain,
        public bool $published,
        public bool $shared,
        public bool $sharedWithMe,
        public array $shareInfo = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            domain: (string) $data['domain'],
            published: (bool) ($data['published'] ?? false),
            shared: (bool) ($data['shared'] ?? false),
            sharedWithMe: (bool) ($data['sharedWithMe'] ?? false),
            shareInfo: $data['shareInfo'] ?? [],
        );
    }
}
