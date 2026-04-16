# Cookie-Script PHP SDK (Saloon v3)

A professional, fully-typed PHP 8.2+ SDK for the Cookie-Script API, built with [Saloon v3](https://docs.saloon.dev).

## Installation

```bash
composer require dimonchoo/cookie-script-sdk
```

## Usage

### 1. Initialize the Connector

```php
use CookieScript\CookieScriptConnector;

$connector = new CookieScriptConnector('YOUR_API_TOKEN');
```

### 2. List Banners

```php
use CookieScript\Requests\Banners\ListBannersRequest;

$response = $connector->send(new ListBannersRequest());
$banners = $response->dto(); // Returns Collection<Banner>
```

### 3. Create a Banner

```php
use CookieScript\Requests\Banners\CreateBannerRequest;

$response = $connector->send(new CreateBannerRequest('example.com'));
$banner = $response->dto(); // Returns Banner entity
```

### 4. Update Banner Settings

```php
use CookieScript\Requests\Banners\UpdateBannerRequest;

$connector->send(new UpdateBannerRequest($bannerId, [
    ['id' => 'banner_color', 'value' => '#ff0000']
]));
```

## Available Requests

### Banners
- `ListBannersRequest()`
- `CreateBannerRequest(string $domain)`
- `ShowBannerRequest(string $id)`
- `UpdateBannerRequest(string $id, array $settings)`
- `DeleteBannerRequest(string $id)`
- `DuplicateBannerRequest(string $id)`
- `ShareBannerRequest(string $id, string $email)`
- `StopShareBannerRequest(string $id, string $email)`

### Cookies
- `GetCookiesRequest(string $bannerId)`

### Translations
- `GetTranslationsRequest(string $bannerId)`

### Scans
- `ListScansRequest(string $bannerId)`
- `ShowScanRequest(string $scanId)`

### Options
- `GetOptionsRequest()`

## DTOs (Entities)
All responses can be mapped to typed objects using `->dto()`:
- `Banner`, `Cookie`, `Translation`, `Scan`, `BannerOption`.
