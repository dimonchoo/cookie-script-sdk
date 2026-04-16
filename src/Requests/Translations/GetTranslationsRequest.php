<?php

namespace CookieScript\Requests\Translations;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use CookieScript\Entities\Translation;
use Illuminate\Support\Collection;

class GetTranslationsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $bannerId
    ) {}

    public function resolveEndpoint(): string
    {
        return 'translations';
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
            ->map(fn (array $data) => Translation::fromArray($data));
    }
}
