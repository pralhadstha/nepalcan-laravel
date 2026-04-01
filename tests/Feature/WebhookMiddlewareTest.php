<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Feature;

use Illuminate\Support\Facades\Event;
use OmniCargo\NepalCan\Laravel\Tests\TestCase;

class WebhookMiddlewareTest extends TestCase
{
    private array $validPayload = [
        'order_id' => '12345',
        'status' => 'delivered',
        'event' => 'delivery_completed',
        'timestamp' => '2024-01-01T00:00:00Z',
        'test' => false,
    ];

    public function test_valid_user_agent_passes(): void
    {
        Event::fake();

        $response = $this->postJson(
            '/nepalcan/webhook',
            $this->validPayload,
            ['User-Agent' => 'NCM-Webhook/1.0'],
        );

        $response->assertStatus(200);
    }

    public function test_invalid_user_agent_returns_403(): void
    {
        Event::fake();

        $response = $this->postJson(
            '/nepalcan/webhook',
            $this->validPayload,
            ['User-Agent' => 'Mozilla/5.0'],
        );

        $response->assertStatus(403);
    }

    public function test_missing_user_agent_returns_403(): void
    {
        Event::fake();

        $response = $this->post(
            '/nepalcan/webhook',
            $this->validPayload,
            [
                'User-Agent' => '',
                'Content-Type' => 'application/json',
            ],
        );

        $response->assertStatus(403);
    }

    public function test_disabled_validation_passes_any_agent(): void
    {
        Event::fake();

        $this->app['config']->set('nepalcan.webhook.validate_user_agent', false);

        $response = $this->postJson(
            '/nepalcan/webhook',
            $this->validPayload,
            ['User-Agent' => 'Mozilla/5.0'],
        );

        $response->assertStatus(200);
    }
}
