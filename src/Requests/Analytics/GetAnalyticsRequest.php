<?php

namespace CookieScript\Requests\Analytics;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetAnalyticsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $bannerId,
        protected array $params = []
    ) {}

    public function resolveEndpoint(): string
    {
        return 'analytics';
    }

    protected function defaultQuery(): array
    {
        return array_merge(['id' => $this->bannerId], $this->params);
    }
}
