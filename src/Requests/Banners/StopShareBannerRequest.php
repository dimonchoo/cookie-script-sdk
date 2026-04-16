<?php

namespace CookieScript\Requests\Banners;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class StopShareBannerRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $id,
        protected string $email
    ) {}

    public function resolveEndpoint(): string
    {
        return 'banners/stop-share';
    }

    protected function defaultQuery(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    protected function defaultBody(): array
    {
        return [
            'share_email' => $this->email,
        ];
    }

    public function createDto(Response $response): bool
    {
        return (bool) ($response->json('success') ?? false);
    }
}
