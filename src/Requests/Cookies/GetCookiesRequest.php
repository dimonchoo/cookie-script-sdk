<?php

namespace CookieScript\Requests\Cookies;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\Cookie;
use Illuminate\Support\Collection;

class GetCookiesRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $bannerId
    ) {}

    public function resolveEndpoint(): string
    {
        return 'cookies';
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
            ->map(fn (array $data) => Cookie::fromArray($data));
    }
}
