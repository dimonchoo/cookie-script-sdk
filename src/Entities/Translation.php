<?php

namespace CookieScript\Entities;

readonly class Translation
{
    public function __construct(
        public string $language,
        public array $texts,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            language: (string) ($data['language'] ?? 'en'),
            texts: $data['texts'] ?? [],
        );
    }
}
