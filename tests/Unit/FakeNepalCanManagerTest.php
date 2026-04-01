<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use BadMethodCallException;
use OmniCargo\NepalCan\Laravel\Testing\FakeBranchService;
use OmniCargo\NepalCan\Laravel\Testing\FakeNepalCanManager;
use OmniCargo\NepalCan\Laravel\Testing\FakeRateService;
use OmniCargo\NepalCan\Laravel\Testing\FakeShipmentService;
use OmniCargo\NepalCan\Laravel\Testing\FakeStaffService;
use OmniCargo\NepalCan\Laravel\Testing\FakeTicketService;
use OmniCargo\NepalCan\Laravel\Testing\FakeTrackingService;
use OmniCargo\NepalCan\Laravel\Testing\FakeWebhookService;
use PHPUnit\Framework\TestCase;

class FakeNepalCanManagerTest extends TestCase
{
    private FakeNepalCanManager $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeNepalCanManager();
    }

    public function test_tracking_returns_fake_tracking_service(): void
    {
        $this->assertInstanceOf(FakeTrackingService::class, $this->fake->tracking());
    }

    public function test_tracking_returns_same_instance(): void
    {
        $this->assertSame($this->fake->tracking(), $this->fake->tracking());
    }

    public function test_shipments_returns_fake_shipment_service(): void
    {
        $this->assertInstanceOf(FakeShipmentService::class, $this->fake->shipments());
    }

    public function test_shipments_returns_same_instance(): void
    {
        $this->assertSame($this->fake->shipments(), $this->fake->shipments());
    }

    public function test_rates_returns_fake_rate_service(): void
    {
        $this->assertInstanceOf(FakeRateService::class, $this->fake->rates());
    }

    public function test_rates_returns_same_instance(): void
    {
        $this->assertSame($this->fake->rates(), $this->fake->rates());
    }

    public function test_branches_returns_fake_branch_service(): void
    {
        $this->assertInstanceOf(FakeBranchService::class, $this->fake->branches());
    }

    public function test_branches_returns_same_instance(): void
    {
        $this->assertSame($this->fake->branches(), $this->fake->branches());
    }

    public function test_tickets_returns_fake_ticket_service(): void
    {
        $this->assertInstanceOf(FakeTicketService::class, $this->fake->tickets());
    }

    public function test_tickets_returns_same_instance(): void
    {
        $this->assertSame($this->fake->tickets(), $this->fake->tickets());
    }

    public function test_staff_returns_fake_staff_service(): void
    {
        $this->assertInstanceOf(FakeStaffService::class, $this->fake->staff());
    }

    public function test_staff_returns_same_instance(): void
    {
        $this->assertSame($this->fake->staff(), $this->fake->staff());
    }

    public function test_webhooks_returns_fake_webhook_service(): void
    {
        $this->assertInstanceOf(FakeWebhookService::class, $this->fake->webhooks());
    }

    public function test_webhooks_returns_same_instance(): void
    {
        $this->assertSame($this->fake->webhooks(), $this->fake->webhooks());
    }

    public function test_client_throws_not_implemented(): void
    {
        $this->expectException(BadMethodCallException::class);
        $this->expectExceptionMessage('Not implemented in fake');

        $this->fake->client();
    }

    public function test_tracking_preset_works_end_to_end(): void
    {
        $this->fake->tracking()->addResponse('track', [
            'details' => [
                'trackid' => 'NCM-TEST',
                'last_delivery_status' => 'Delivered',
                'vendor' => 'Test',
                'vendor_phone' => '9800000000',
                'receiver' => 'User',
                'receiver_phone' => '9800000001',
                'receiver_address' => 'KTM',
                'destination' => 'KTM',
                'weight' => '1.00',
                'delivery_charge' => '100.00',
                'cod_charge' => '0.00',
            ],
            'status' => ['Delivered - 2026-03-25 10:00 AM'],
        ]);

        $result = $this->fake->tracking()->track('NCM-TEST');

        $this->assertSame('NCM-TEST', $result->trackId);
        $this->assertSame('Delivered', $result->lastDeliveryStatus);
        $this->assertTrue($this->fake->tracking()->assertCalled('track'));
        $this->assertSame(1, $this->fake->tracking()->callCount('track'));
    }
}
