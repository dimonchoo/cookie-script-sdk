<?php

namespace CookieScript\Requests\Consents;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class DownloadConsentsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $bannerId
    ) {}

    public function resolveEndpoint(): string
    {
        return 'consents';
    }

    protected function defaultBody(): array
    {
        return [
            'id' => $this->bannerId,
        ];
    }
}
