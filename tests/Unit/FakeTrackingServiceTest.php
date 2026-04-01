<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Laravel\Testing\FakeTrackingService;
use OmniCargo\NepalCan\Resources\OrderStatus;
use OmniCargo\NepalCan\Resources\TrackingDetail;
use PHPUnit\Framework\TestCase;

class FakeTrackingServiceTest extends TestCase
{
    private FakeTrackingService $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeTrackingService();
    }

    public function test_track_returns_tracking_detail_from_preset(): void
    {
        $this->fake->addResponse('track', [
            'details' => [
                'trackid' => '8D634706B3394C3',
                'last_delivery_status' => 'Pickup Order Created',
                'vendor' => 'Demo Vendor',
                'vendor_phone' => '9821413030',
                'receiver' => 'Test User',
                'receiver_phone' => '9842227083',
                'receiver_address' => 990,
                'destination' => 'TINKUNE',
                'weight' => '1.00',
                'delivery_charge' => '99.00',
                'cod_charge' => '3208.00',
            ],
            'status' => ['Pickup Order Created - 2026-03-23 04:43 AM'],
        ]);

        $result = $this->fake->track('8D634706B3394C3');

        $this->assertInstanceOf(TrackingDetail::class, $result);
        $this->assertSame('8D634706B3394C3', $result->trackId);
        $this->assertSame('Pickup Order Created', $result->lastDeliveryStatus);
        $this->assertSame('Demo Vendor', $result->vendor);
    }

    public function test_track_throws_when_no_response_configured(): void
    {
        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('No fake response configured for track');

        $this->fake->track('NONEXISTENT');
    }

    public function test_get_status_history_returns_order_statuses(): void
    {
        $this->fake->addResponse('getStatusHistory', [
            ['orderid' => 123, 'status' => 'Picked Up', 'added_time' => '2026-03-20 10:00'],
            ['orderid' => 123, 'status' => 'In Transit', 'added_time' => '2026-03-21 14:00'],
        ]);

        $result = $this->fake->getStatusHistory(123);

        $this->assertCount(2, $result);
        $this->assertInstanceOf(OrderStatus::class, $result[0]);
        $this->assertSame('Picked Up', $result[0]->status);
        $this->assertSame('In Transit', $result[1]->status);
    }

    public function test_get_status_history_returns_empty_when_no_response(): void
    {
        $result = $this->fake->getStatusHistory(999);

        $this->assertSame([], $result);
    }

    public function test_get_bulk_statuses_returns_preset_data(): void
    {
        $this->fake->addResponse('getBulkStatuses', [
            'result' => [['id' => 1, 'status' => 'Delivered']],
            'errors' => [],
        ]);

        $result = $this->fake->getBulkStatuses([1, 2]);

        $this->assertSame([['id' => 1, 'status' => 'Delivered']], $result['result']);
        $this->assertSame([], $result['errors']);
    }

    public function test_get_bulk_statuses_returns_default_when_no_response(): void
    {
        $result = $this->fake->getBulkStatuses([1]);

        $this->assertSame(['result' => [], 'errors' => []], $result);
    }

    public function test_assert_called_returns_true_after_call(): void
    {
        $this->assertFalse($this->fake->assertCalled('track'));

        $this->fake->addResponse('track', ['details' => [], 'status' => []]);
        $this->fake->track('ABC');

        $this->assertTrue($this->fake->assertCalled('track'));
    }

    public function test_call_count_tracks_multiple_calls(): void
    {
        $this->assertSame(0, $this->fake->callCount('getStatusHistory'));

        $this->fake->getStatusHistory(1);
        $this->fake->getStatusHistory(2);
        $this->fake->getStatusHistory(3);

        $this->assertSame(3, $this->fake->callCount('getStatusHistory'));
    }

    public function test_reset_clears_calls_and_responses(): void
    {
        $this->fake->addResponse('track', ['details' => [], 'status' => []]);
        $this->fake->track('ABC');

        $this->assertTrue($this->fake->assertCalled('track'));

        $this->fake->reset();

        $this->assertFalse($this->fake->assertCalled('track'));
        $this->assertSame(0, $this->fake->callCount('track'));

        $this->expectException(NotFoundException::class);
        $this->fake->track('ABC');
    }

    public function test_responses_are_consumed_in_order(): void
    {
        $this->fake->addResponse('track', [
            'details' => ['trackid' => 'FIRST', 'last_delivery_status' => ''],
            'status' => [],
        ]);
        $this->fake->addResponse('track', [
            'details' => ['trackid' => 'SECOND', 'last_delivery_status' => ''],
            'status' => [],
        ]);

        $first = $this->fake->track('X');
        $second = $this->fake->track('Y');

        $this->assertSame('FIRST', $first->trackId);
        $this->assertSame('SECOND', $second->trackId);
    }
}
