<?php

namespace Webkul\Textify\Services;

use DevWizard\Textify\Facades\Textify;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;

class TextifyManager
{
    /**
     * The credential fields stored per provider in the admin panel, keyed by
     * the provider slug. Each maps a core-config field name to the matching
     * key inside `config('textify.providers.<provider>')`.
     *
     * @var array<string, array<string, string>>
     */
    protected array $providerFields = [
        'mimsms' => [
            'username' => 'username',
            'apikey' => 'apikey',
            'sender_id' => 'sender_id',
            'transaction_type' => 'transaction_type',
            'campaign_id' => 'campaign_id',
            'base_uri' => 'base_uri',
        ],
        'revesms' => [
            'apikey' => 'apikey',
            'secretkey' => 'secretkey',
            'client_id' => 'client_id',
            'sender_id' => 'sender_id',
            'base_uri' => 'base_uri',
            'balance_uri' => 'balance_uri',
        ],
        'bulksmsbd' => [
            'api_key' => 'api_key',
            'sender_id' => 'sender_id',
            'base_uri' => 'base_uri',
        ],
        'alphasms' => [
            'api_key' => 'api_key',
            'sender_id' => 'sender_id',
            'base_uri' => 'base_uri',
        ],
        'esms' => [
            'api_token' => 'api_token',
            'sender_id' => 'sender_id',
            'base_uri' => 'base_uri',
        ],
        'dhorola' => [
            'api_key' => 'api_key',
            'sender_id' => 'sender_id',
            'base_uri' => 'base_uri',
        ],
        'twilio' => [
            'account_sid' => 'account_sid',
            'auth_token' => 'auth_token',
            'from' => 'from',
        ],
        'nexmo' => [
            'api_key' => 'api_key',
            'api_secret' => 'api_secret',
            'from' => 'from',
        ],
    ];

    /**
     * Whether the admin has enabled panel-driven Textify configuration.
     */
    public function isEnabled(): bool
    {
        return (bool) core()->getConfigData('textify.general.settings.enabled');
    }

    /**
     * Push the admin panel settings into the live `textify` config so the
     * DevWizard Textify package sends through the panel-selected provider.
     *
     * Only non-empty values are applied, so any field left blank falls back to
     * the package default / environment variable. Runs defensively during boot:
     * if the core_config table is not migrated yet (fresh install, CI), it is a
     * no-op instead of throwing.
     */
    public function applyConfig(): void
    {
        try {
            if (! Schema::hasTable('core_config')) {
                return;
            }

            if (! $this->isEnabled()) {
                return;
            }
        } catch (\Throwable $e) {
            return;
        }

        $this->applyIfPresent('textify.default', core()->getConfigData('textify.general.settings.default_provider'));
        $this->applyIfPresent('textify.fallback', core()->getConfigData('textify.general.settings.fallback_provider'));

        $this->applyIfPresent('textify.activity_tracking.enabled', $this->bool('textify.general.settings.activity_tracking_enabled'));
        $this->applyIfPresent('textify.activity_tracking.driver', core()->getConfigData('textify.general.settings.activity_driver'));

        $this->applyIfPresent('textify.logging.enabled', $this->bool('textify.general.settings.logging_enabled'));
        $this->applyIfPresent('textify.logging.log_successful', $this->bool('textify.general.settings.log_successful'));
        $this->applyIfPresent('textify.logging.log_failed', $this->bool('textify.general.settings.log_failed'));

        foreach ($this->providerFields as $provider => $fields) {
            foreach ($fields as $configField => $textifyKey) {
                $this->applyIfPresent(
                    "textify.providers.{$provider}.{$textifyKey}",
                    core()->getConfigData("textify.{$provider}.credentials.{$configField}")
                );
            }
        }
    }

    /**
     * Set a config value only when it is not null / not an empty string.
     */
    protected function applyIfPresent(string $key, mixed $value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        Config::set($key, $value);
    }

    /**
     * Read a boolean-ish core config value as a real bool, preserving "not set"
     * as null so it does not override the package default.
     */
    protected function bool(string $key): ?bool
    {
        $value = core()->getConfigData($key);

        if ($value === null || $value === '') {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Send a one-off SMS through the currently configured provider. Used by the
     * "Send test SMS" tool on the configuration screen.
     *
     * @return array{success: bool, message: string}
     */
    public function sendTest(string $to, string $message): array
    {
        $this->applyConfig();

        try {
            $response = Textify::send($to, $message);

            $ok = is_object($response) && method_exists($response, 'isSuccessful')
                ? $response->isSuccessful()
                : true;

            $detail = is_object($response) && method_exists($response, 'getMessage')
                ? (string) $response->getMessage()
                : '';

            return [
                'success' => $ok,
                'message' => $detail,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
