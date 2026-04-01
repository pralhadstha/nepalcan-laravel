<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Laravel\Tests\TestCase;

class ConfigTest extends TestCase
{
    public function test_default_config_values(): void
    {
        $this->assertSame('test-token-123', config('nepalcan.api_token'));
        $this->assertSame('sandbox', config('nepalcan.environment'));
        $this->assertNull(config('nepalcan.base_url'));
    }

    public function test_webhook_default_config(): void
    {
        $this->assertTrue(config('nepalcan.webhook.validate_user_agent'));
        $this->assertSame('/nepalcan/webhook', config('nepalcan.webhook.path'));
        $this->assertSame([], config('nepalcan.webhook.middleware'));
    }
}
