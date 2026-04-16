<?php

namespace CookieScript\Entities;

readonly class Scan
{
    public function __construct(
        public string $id,
        public string $date,
        public string $status,
        public int $pagesScanned,
        public int $cookiesFound,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            date: (string) ($data['date'] ?? ''),
            status: (string) ($data['status'] ?? ''),
            pagesScanned: (int) ($data['pages_scanned'] ?? 0),
            cookiesFound: (int) ($data['cookies_found'] ?? 0),
        );
    }
}
