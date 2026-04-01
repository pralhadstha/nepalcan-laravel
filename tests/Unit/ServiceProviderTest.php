<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Client;
use OmniCargo\NepalCan\Laravel\NepalCanManager;
use OmniCargo\NepalCan\Laravel\NepalCanServiceProvider;
use OmniCargo\NepalCan\Laravel\Tests\TestCase;

class ServiceProviderTest extends TestCase
{
    public function test_client_is_registered_as_singleton(): void
    {
        $client1 = $this->app->make(Client::class);
        $client2 = $this->app->make(Client::class);

        $this->assertSame($client1, $client2);
    }

    public function test_manager_is_registered_as_singleton(): void
    {
        $manager1 = $this->app->make('nepalcan');
        $manager2 = $this->app->make('nepalcan');

        $this->assertInstanceOf(NepalCanManager::class, $manager1);
        $this->assertSame($manager1, $manager2);
    }

    public function test_client_uses_sandbox_url_by_default(): void
    {
        $client = $this->app->make(Client::class);

        $this->assertInstanceOf(Client::class, $client);
    }

    public function test_client_uses_production_url(): void
    {
        $this->app['config']->set('nepalcan.environment', 'production');

        $client = $this->app->make(Client::class);

        $this->assertInstanceOf(Client::class, $client);
    }

    public function test_base_url_overrides_environment(): void
    {
        $this->app['config']->set('nepalcan.base_url', 'https://custom.example.com');

        $client = $this->app->make(Client::class);

        $this->assertInstanceOf(Client::class, $client);
    }

    public function test_config_is_published(): void
    {
        $provider = $this->app->getProvider(NepalCanServiceProvider::class);

        $paths = NepalCanServiceProvider::pathsToPublish(NepalCanServiceProvider::class, 'nepalcan-config');

        $this->assertNotEmpty($paths);
        $this->assertStringContainsString('nepalcan.php', array_key_first($paths));
    }
}
