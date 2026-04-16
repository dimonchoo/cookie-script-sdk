<?php

namespace CookieScript\Requests\Banners;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\Banner;
use Saloon\Traits\Body\HasJsonBody;

class CreateBannerRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $domain
    ) {}

    public function resolveEndpoint(): string
    {
        return 'banners/create';
    }

    protected function defaultBody(): array
    {
        return [
            'domain' => $this->domain,
        ];
    }

    public function createDto(Response $response): Banner
    {
        return Banner::fromArray($response->json('data'));
    }
}
