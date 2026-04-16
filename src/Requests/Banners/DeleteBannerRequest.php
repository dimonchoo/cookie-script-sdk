<?php

namespace CookieScript\Requests\Banners;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class DeleteBannerRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected string $id
    ) {}

    public function resolveEndpoint(): string
    {
        return 'banners/delete';
    }

    protected function defaultQuery(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    public function createDto(Response $response): bool
    {
        return (bool) ($response->json('success') ?? false);
    }
}
