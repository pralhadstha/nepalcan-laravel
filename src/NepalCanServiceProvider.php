<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel;

use Illuminate\Support\ServiceProvider;
use OmniCargo\NepalCan\Client;
use OmniCargo\NepalCan\Config;
use OmniCargo\NepalCan\Services\WebhookService;

class NepalCanServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/nepalcan.php', 'nepalcan');

        $this->app->singleton(Client::class, function ($app): Client {
            $config = $app['config']['nepalcan'];

            $baseUrl = $config['base_url']
                ?? ($config['environment'] === 'production'
                    ? Config::BASE_URL_PRODUCTION
                    : Config::BASE_URL_SANDBOX);

            return new Client(
                apiToken: $config['api_token'],
                baseUrl: $baseUrl,
            );
        });

        $this->app->singleton('nepalcan', function ($app): NepalCanManager {
            return new NepalCanManager($app->make(Client::class));
        });

        $this->app->singleton(WebhookService::class, function ($app): WebhookService {
            return $app->make(Client::class)->webhooks;
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/nepalcan.php' => config_path('nepalcan.php'),
            ], 'nepalcan-config');
        }

        $this->registerWebhookRoute();
    }

    protected function registerWebhookRoute(): void
    {
        $path = $this->app['config']['nepalcan.webhook.path'] ?? null;

        if ($path === null) {
            return;
        }

        $middleware = array_merge(
            [Http\Middleware\ValidateNepalCanWebhook::class],
            $this->app['config']['nepalcan.webhook.middleware'] ?? [],
        );

        $this->app['router']->post($path, [
            'uses' => Http\Controllers\WebhookController::class . '@handle',
            'middleware' => $middleware,
        ]);
    }
}
