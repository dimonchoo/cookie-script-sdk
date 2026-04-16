<?php

namespace CookieScript\Requests\Translations;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetSupportLanguagesRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $bannerId
    ) {}

    public function resolveEndpoint(): string
    {
        return 'translations/support-languages';
    }

    protected function defaultQuery(): array
    {
        return [
            'id' => $this->bannerId,
        ];
    }
}
