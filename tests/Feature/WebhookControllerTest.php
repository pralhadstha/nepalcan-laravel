<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Feature;

use Illuminate\Support\Facades\Event;
use OmniCargo\NepalCan\Laravel\Events\DeliveryCompleted;
use OmniCargo\NepalCan\Laravel\Events\NepalCanWebhookReceived;
use OmniCargo\NepalCan\Laravel\Events\OrderArrived;
use OmniCargo\NepalCan\Laravel\Events\OrderDispatched;
use OmniCargo\NepalCan\Laravel\Events\PickupCompleted;
use OmniCargo\NepalCan\Laravel\Events\SentForDelivery;
use OmniCargo\NepalCan\Laravel\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class WebhookControllerTest extends TestCase
{
    private function webhookPayload(string $event = 'delivery_completed'): array
    {
        return [
            'order_id' => '12345',
            'status' => 'delivered',
            'event' => $event,
            'timestamp' => '2024-01-01T00:00:00Z',
            'test' => false,
        ];
    }

    private function postWebhook(array $payload): \Illuminate\Testing\TestResponse
    {
        return $this->postJson(
            '/nepalcan/webhook',
            $payload,
            ['User-Agent' => 'NCM-Webhook/1.0'],
        );
    }

    public function test_webhook_dispatches_generic_event(): void
    {
        Event::fake();

        $this->postWebhook($this->webhookPayload());

        Event::assertDispatched(NepalCanWebhookReceived::class, function ($event) {
            return $event->webhook->orderId === '12345';
        });
    }

    public function test_webhook_dispatches_specific_event(): void
    {
        Event::fake();

        $this->postWebhook($this->webhookPayload('delivery_completed'));

        Event::assertDispatched(NepalCanWebhookReceived::class);
        Event::assertDispatched(DeliveryCompleted::class);
    }

    #[DataProvider('eventTypeProvider')]
    public function test_each_event_type_maps_correctly(string $eventType, string $eventClass): void
    {
        Event::fake();

        $this->postWebhook($this->webhookPayload($eventType));

        Event::assertDispatched($eventClass);
    }

    public static function eventTypeProvider(): array
    {
        return [
            'pickup_completed' => ['pickup_completed', PickupCompleted::class],
            'sent_for_delivery' => ['sent_for_delivery', SentForDelivery::class],
            'order_dispatched' => ['order_dispatched', OrderDispatched::class],
            'order_arrived' => ['order_arrived', OrderArrived::class],
            'delivery_completed' => ['delivery_completed', DeliveryCompleted::class],
        ];
    }

    public function test_unknown_event_dispatches_only_generic(): void
    {
        Event::fake();

        $this->postWebhook($this->webhookPayload('some_unknown_event'));

        Event::assertDispatched(NepalCanWebhookReceived::class);
        Event::assertNotDispatched(PickupCompleted::class);
        Event::assertNotDispatched(SentForDelivery::class);
        Event::assertNotDispatched(OrderDispatched::class);
        Event::assertNotDispatched(OrderArrived::class);
        Event::assertNotDispatched(DeliveryCompleted::class);
    }

    public function test_webhook_returns_ok_response(): void
    {
        Event::fake();

        $response = $this->postWebhook($this->webhookPayload());

        $response->assertStatus(200);
        $response->assertJson(['status' => 'ok']);
    }

    public function test_webhook_route_is_not_registered_when_path_is_null(): void
    {
        // Verify route IS registered by default
        $hasRoute = collect($this->app['router']->getRoutes()->getRoutes())
            ->contains(fn ($route) => $route->uri() === 'nepalcan/webhook');
        $this->assertTrue($hasRoute);

        // Now verify it would NOT be registered with null path
        // by testing the provider against a fresh router
        $this->app['config']->set('nepalcan.webhook.path', null);
        $freshRouter = new \Illuminate\Routing\Router($this->app['events'], $this->app);
        $this->app->instance('router', $freshRouter);

        $provider = new \OmniCargo\NepalCan\Laravel\NepalCanServiceProvider($this->app);
        $provider->boot();

        $hasRoute = collect($freshRouter->getRoutes()->getRoutes())
            ->contains(fn ($route) => $route->uri() === 'nepalcan/webhook');
        $this->assertFalse($hasRoute);
    }
}
