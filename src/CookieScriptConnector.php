<?php

namespace CookieScript;

use Saloon\Http\Connector;
use Saloon\Http\Auth\TokenAuthenticator;

class CookieScriptConnector extends Connector
{
    public function __construct(
        protected readonly string $apiToken
    ) {}

    public function resolveBaseUrl(): string
    {
        return 'https://cookie-script.com/api/open/v1/';
    }

    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    protected function defaultAuth(): TokenAuthenticator
    {
        return new TokenAuthenticator($this->apiToken);
    }
}
