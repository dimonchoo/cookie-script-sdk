<?php

namespace CookieScript\Requests\Scans;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\Scan;

class ShowScanRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $scanId
    ) {}

    public function resolveEndpoint(): string
    {
        return 'scans/show';
    }

    protected function defaultQuery(): array
    {
        return [
            'id' => $this->scanId,
        ];
    }

    public function createDto(Response $response): Scan
    {
        return Scan::fromArray($response->json('data'));
    }
}
