<?php

namespace CookieScript\Requests\Banners;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\Banner;
use Illuminate\Support\Collection;

class ListBannersRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return 'banners';
    }

    public function createDto(Response $response): Collection
    {
        return collect($response->json('data'))
            ->map(fn (array $data) => Banner::fromArray($data));
    }
}
