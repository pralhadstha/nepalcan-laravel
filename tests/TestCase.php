<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use OmniCargo\NepalCan\Laravel\Facades\NepalCan;
use OmniCargo\NepalCan\Laravel\NepalCanServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [NepalCanServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'NepalCan' => NepalCan::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('nepalcan.api_token', 'test-token-123');
        $app['config']->set('nepalcan.environment', 'sandbox');
    }
}
