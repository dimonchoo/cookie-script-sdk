<?php

namespace CookieScript\Requests\Options;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\BannerOption;
use Illuminate\Support\Collection;

class GetOptionsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return 'options';
    }

    public function createDto(Response $response): Collection
    {
        return collect($response->json('data'))
            ->map(fn (array $data) => BannerOption::fromArray($data));
    }
}
