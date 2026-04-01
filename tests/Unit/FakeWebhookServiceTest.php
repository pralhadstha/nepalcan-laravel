<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Exceptions\WebhookException;
use OmniCargo\NepalCan\Laravel\Testing\FakeWebhookService;
use OmniCargo\NepalCan\Resources\Webhook;
use PHPUnit\Framework\TestCase;

class FakeWebhookServiceTest extends TestCase
{
    private FakeWebhookService $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeWebhookService();
    }

    public function test_parse_returns_webhook_from_preset(): void
    {
        $this->fake->addResponse('parse', [
            'order_id' => '123',
            'status' => 'Delivered',
            'event' => 'delivery_completed',
            'timestamp' => '2026-03-25 10:00',
            'test' => false,
        ]);

        $webhook = $this->fake->parse('{"order_id":"123"}');

        $this->assertInstanceOf(Webhook::class, $webhook);
        $this->assertSame('123', $webhook->orderId);
        $this->assertSame('delivery_completed', $webhook->event);
    }

    public function test_parse_throws_when_no_preset(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('No fake response configured for parse');

        $this->fake->parse('{}');
    }

    public function test_parse_from_array_returns_webhook(): void
    {
        $this->fake->addResponse('parseFromArray', [
            'order_id' => '456',
            'status' => 'Picked Up',
            'event' => 'pickup_completed',
            'timestamp' => '2026-03-25 11:00',
        ]);

        $webhook = $this->fake->parseFromArray(['order_id' => '456']);

        $this->assertInstanceOf(Webhook::class, $webhook);
        $this->assertSame('456', $webhook->orderId);
    }

    public function test_parse_from_array_throws_when_no_preset(): void
    {
        $this->expectException(WebhookException::class);
        $this->fake->parseFromArray([]);
    }

    public function test_is_valid_user_agent_defaults_to_true(): void
    {
        $this->assertTrue($this->fake->isValidUserAgent('anything'));
    }

    public function test_is_valid_user_agent_returns_preset(): void
    {
        $this->fake->addUserAgentResponse(false);
        $this->fake->addUserAgentResponse(true);

        $this->assertFalse($this->fake->isValidUserAgent('Bad-Agent'));
        $this->assertTrue($this->fake->isValidUserAgent('NCM-Webhook/1.0'));
    }

    public function test_call_tracking(): void
    {
        $this->assertFalse($this->fake->assertCalled('parse'));
        $this->assertFalse($this->fake->assertCalled('isValidUserAgent'));

        $this->fake->addResponse('parse', ['order_id' => '1', 'event' => 'test']);
        $this->fake->parse('{}');
        $this->fake->isValidUserAgent('NCM-Webhook/1.0');

        $this->assertTrue($this->fake->assertCalled('parse'));
        $this->assertTrue($this->fake->assertCalled('isValidUserAgent'));
        $this->assertSame(1, $this->fake->callCount('parse'));
        $this->assertSame(1, $this->fake->callCount('isValidUserAgent'));
    }

    public function test_reset_clears_all_state(): void
    {
        $this->fake->addResponse('parse', ['order_id' => '1', 'event' => 'test']);
        $this->fake->addUserAgentResponse(false);
        $this->fake->parse('{}');
        $this->fake->isValidUserAgent('test');

        $this->fake->reset();

        $this->assertFalse($this->fake->assertCalled('parse'));
        $this->assertFalse($this->fake->assertCalled('isValidUserAgent'));
        $this->assertTrue($this->fake->isValidUserAgent('test'));

        $this->expectException(WebhookException::class);
        $this->fake->parse('{}');
    }

    public function test_responses_consumed_in_order(): void
    {
        $this->fake->addResponse('parse', ['order_id' => 'FIRST', 'event' => 'a']);
        $this->fake->addResponse('parse', ['order_id' => 'SECOND', 'event' => 'b']);

        $first = $this->fake->parse('1');
        $second = $this->fake->parse('2');

        $this->assertSame('FIRST', $first->orderId);
        $this->assertSame('SECOND', $second->orderId);
    }
}
