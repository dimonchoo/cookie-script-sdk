<?php

namespace CookieScript\Requests\Banners;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\Banner;

class ShowBannerRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $id
    ) {}

    public function resolveEndpoint(): string
    {
        return 'banners/show';
    }

    protected function defaultQuery(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    public function createDto(Response $response): Banner
    {
        return Banner::fromArray($response->json('data'));
    }
}
