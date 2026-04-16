<?php

namespace CookieScript\Requests\Banners;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateBannerRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        protected string $id,
        protected array $settings
    ) {}

    public function resolveEndpoint(): string
    {
        return 'banners/update';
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
            'settings' => $this->settings,
        ];
    }

    public function createDto(Response $response): bool
    {
        return (bool) ($response->json('success') ?? false);
    }
}
