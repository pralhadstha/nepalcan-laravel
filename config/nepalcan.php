<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | API Token
    |--------------------------------------------------------------------------
    |
    | Your Nepal Can Move API token. Obtain this from the NCM dashboard.
    |
    */
    'api_token' => env('NEPALCAN_API_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | Set to "production" to use the live API, or "sandbox" for testing.
    | This determines which base URL is used.
    |
    */
    'environment' => env('NEPALCAN_ENVIRONMENT', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | Base URL Override
    |--------------------------------------------------------------------------
    |
    | Optionally override the base URL entirely. When set, this takes
    | precedence over the 'environment' setting above. Default: null.
    |
    */
    'base_url' => env('NEPALCAN_BASE_URL'),

    /*
    |--------------------------------------------------------------------------
    | Webhook
    |--------------------------------------------------------------------------
    |
    | Configuration for incoming webhook handling.
    |
    */
    'webhook' => [
        /*
        | Enable user-agent validation for incoming webhooks.
        | When true, requests must have a User-Agent starting with "NCM-Webhook/".
        */
        'validate_user_agent' => env('NEPALCAN_WEBHOOK_VALIDATE_UA', true),

        /*
        | The URI path where the webhook controller will be registered.
        | Set to null to disable automatic route registration.
        */
        'path' => env('NEPALCAN_WEBHOOK_PATH', '/nepalcan/webhook'),

        /*
        | Middleware to apply to the webhook route.
        */
        'middleware' => [],
    ],
];
