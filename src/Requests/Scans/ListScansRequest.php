<?php

namespace CookieScript\Requests\Scans;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\Scan;
use Illuminate\Support\Collection;

class ListScansRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $bannerId
    ) {}

    public function resolveEndpoint(): string
    {
        return 'scans';
    }

    protected function defaultQuery(): array
    {
        return [
            'id' => $this->bannerId,
        ];
    }

    public function createDto(Response $response): Collection
    {
        return collect($response->json('data'))
            ->map(fn (array $data) => Scan::fromArray($data));
    }
}
