# SMS Gateway (Textify) for Bagisto

Configure [DevWizard Laravel Textify](https://github.com/DevWizardHQ/laravel-textify) entirely from the Bagisto admin panel. Pick your SMS provider, enter credentials, and send transactional messages (OTPs, order updates) without touching `.env` or `config/textify.php`.

Supported gateways: **MimSMS, REVE SMS, BulkSMSBD, Alpha SMS, eSMS, DhorolaSMS, Twilio, Nexmo (Vonage)** — plus the `log` / `array` drivers for testing.

## Features

- A dedicated **SMS Gateway** tab under admin *Configure* with one card per provider.
- Choose a **default** and **fallback** provider, toggle **activity tracking** and **logging** — all from the panel.
- Panel settings are bridged into the live `textify` config at runtime, so the standard `Textify` facade and notification channel keep working unchanged.
- Built-in **Send Test SMS** tool to verify credentials in one click.
- English + Bengali translations.

## Requirements

- Bagisto 2.x (Laravel 12, PHP 8.3+)
- [`devwizardhq/laravel-textify`](https://packagist.org/packages/devwizardhq/laravel-textify) `^1.6` (installed automatically as a dependency)

## Installation

### Via Packagist / VCS

```bash
composer require kbtonmoy/bd-sms-gateway-for-bagisto
```

If installing from the GitHub repo directly, add the VCS repository to your project `composer.json` first:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/kbtonmoy/bd-sms-gateway-for-bagisto" }
]
```

### Register the service provider

The Laravel provider is auto-discovered. If your Bagisto build lists providers explicitly, add it to `bootstrap/providers.php`:

```php
Webkul\Textify\Providers\TextifyServiceProvider::class,
```

No Concord/model registration is required — this package ships no models.

### Finish up

```bash
php artisan optimize:clear
```

Then open **Admin → Configure → SMS Gateway**.

## Usage

1. In **SMS Gateway → General**, enable the gateway and pick your **Default Provider** (and optionally a **Fallback Provider**).
2. Open the matching provider card (e.g. **MimSMS**) and fill in the credentials.
3. Save, then use **Send Test SMS** on the General card to confirm it works.

Once configured, send SMS anywhere in your app exactly as documented by Textify:

```php
use DevWizard\Textify\Facades\Textify;

Textify::send('01712345678', 'Your OTP is 123456');

Textify::to('01712345678')
    ->message('Order #1001 has been shipped.')
    ->send();
```

### How the config bridge works

When the gateway is **enabled**, the package maps each saved admin value onto the corresponding `config('textify.*')` key during application boot (before any SMS is sent). Any field left **blank** falls back to the package default / environment variable, so you can mix panel config with `.env` if you prefer.

If the gateway is **disabled**, the package leaves your `config/textify.php` and env values untouched.

### Optional: activity tracking table

To store a history of every SMS (when *Activity Tracking* is set to *Database*), run Textify's own migration:

```bash
php artisan textify:table
php artisan migrate
```

## License

MIT © Khabirul Basar
