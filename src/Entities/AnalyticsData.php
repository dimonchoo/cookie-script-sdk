<?php

namespace CookieScript\Entities;

readonly class AnalyticsData
{
    public function __construct(
        public array $summary,
        public array $daily,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            summary: $data['summary'] ?? [],
            daily: $data['daily'] ?? [],
        );
    }
}
