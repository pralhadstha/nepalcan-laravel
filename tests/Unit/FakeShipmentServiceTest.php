<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Exceptions\ValidationException;
use OmniCargo\NepalCan\Laravel\Testing\FakeShipmentService;
use OmniCargo\NepalCan\Resources\Order;
use OmniCargo\NepalCan\Resources\OrderComment;
use PHPUnit\Framework\TestCase;

class FakeShipmentServiceTest extends TestCase
{
    private FakeShipmentService $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeShipmentService();
    }

    public function test_create_returns_order_from_preset(): void
    {
        $this->fake->addResponse('create', [
            'orderid' => 123,
            'cod_charge' => '1500',
            'delivery_charge' => '100',
            'last_delivery_status' => 'Pickup Order Created',
            'payment_status' => 'Pending',
        ]);

        $order = $this->fake->create(['receiver_name' => 'Test']);

        $this->assertInstanceOf(Order::class, $order);
        $this->assertSame(123, $order->orderId);
        $this->assertSame('1500', $order->codCharge);
    }

    public function test_create_throws_when_no_preset(): void
    {
        $this->expectException(ValidationException::class);
        $this->fake->create(['receiver_name' => 'Test']);
    }

    public function test_find_returns_order_from_preset(): void
    {
        $this->fake->addResponse('find', [
            'orderid' => 456,
            'cod_charge' => '2000',
            'delivery_charge' => '150',
            'last_delivery_status' => 'Delivered',
            'payment_status' => 'Paid',
        ]);

        $order = $this->fake->find(456);

        $this->assertInstanceOf(Order::class, $order);
        $this->assertSame(456, $order->orderId);
    }

    public function test_find_throws_when_no_preset(): void
    {
        $this->expectException(NotFoundException::class);
        $this->fake->find(999);
    }

    public function test_get_comments_returns_comments(): void
    {
        $this->fake->addResponse('getComments', [
            ['orderid' => 123, 'comments' => 'Test comment', 'addedBy' => 'Admin', 'added_time' => '2026-03-20'],
        ]);

        $comments = $this->fake->getComments(123);

        $this->assertCount(1, $comments);
        $this->assertInstanceOf(OrderComment::class, $comments[0]);
        $this->assertSame('Test comment', $comments[0]->comments);
    }

    public function test_get_comments_returns_empty_when_no_preset(): void
    {
        $this->assertSame([], $this->fake->getComments(123));
    }

    public function test_get_bulk_comments_returns_comments(): void
    {
        $this->fake->addResponse('getBulkComments', [
            ['orderid' => 1, 'comments' => 'Comment 1', 'addedBy' => 'Admin', 'added_time' => '2026-03-20'],
        ]);

        $comments = $this->fake->getBulkComments();

        $this->assertCount(1, $comments);
        $this->assertInstanceOf(OrderComment::class, $comments[0]);
    }

    public function test_add_comment_returns_preset_or_default(): void
    {
        $result = $this->fake->addComment(123, 'Hello');
        $this->assertSame(['status' => 'ok'], $result);

        $this->fake->addResponse('addComment', ['status' => 'created', 'id' => 1]);
        $result = $this->fake->addComment(123, 'World');
        $this->assertSame(['status' => 'created', 'id' => 1], $result);
    }

    public function test_return_order_returns_preset_or_default(): void
    {
        $result = $this->fake->returnOrder(123);
        $this->assertSame(['status' => 'ok'], $result);
    }

    public function test_create_exchange_returns_preset_or_default(): void
    {
        $result = $this->fake->createExchange(123);
        $this->assertSame(['status' => 'ok'], $result);
    }

    public function test_redirect_returns_preset_or_default(): void
    {
        $result = $this->fake->redirect(123, ['address' => 'Pokhara']);
        $this->assertSame(['status' => 'ok'], $result);
    }

    public function test_call_tracking(): void
    {
        $this->assertFalse($this->fake->assertCalled('create'));
        $this->assertSame(0, $this->fake->callCount('create'));

        $this->fake->addResponse('create', ['orderid' => 1]);
        $this->fake->create([]);

        $this->assertTrue($this->fake->assertCalled('create'));
        $this->assertSame(1, $this->fake->callCount('create'));
    }

    public function test_reset_clears_state(): void
    {
        $this->fake->addResponse('find', ['orderid' => 1]);
        $this->fake->find(1);

        $this->fake->reset();

        $this->assertFalse($this->fake->assertCalled('find'));
        $this->expectException(NotFoundException::class);
        $this->fake->find(1);
    }
}
