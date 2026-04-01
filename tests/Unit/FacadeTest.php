<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Client;
use OmniCargo\NepalCan\Laravel\Facades\NepalCan;
use OmniCargo\NepalCan\Laravel\Tests\TestCase;
use OmniCargo\NepalCan\Services\BranchService;
use OmniCargo\NepalCan\Services\RateService;
use OmniCargo\NepalCan\Services\ShipmentService;
use OmniCargo\NepalCan\Services\StaffService;
use OmniCargo\NepalCan\Services\TicketService;
use OmniCargo\NepalCan\Services\TrackingService;
use OmniCargo\NepalCan\Services\WebhookService;

class FacadeTest extends TestCase
{
    public function test_shipments_returns_shipment_service(): void
    {
        $this->assertInstanceOf(ShipmentService::class, NepalCan::shipments());
    }

    public function test_tracking_returns_tracking_service(): void
    {
        $this->assertInstanceOf(TrackingService::class, NepalCan::tracking());
    }

    public function test_rates_returns_rate_service(): void
    {
        $this->assertInstanceOf(RateService::class, NepalCan::rates());
    }

    public function test_branches_returns_branch_service(): void
    {
        $this->assertInstanceOf(BranchService::class, NepalCan::branches());
    }

    public function test_tickets_returns_ticket_service(): void
    {
        $this->assertInstanceOf(TicketService::class, NepalCan::tickets());
    }

    public function test_staff_returns_staff_service(): void
    {
        $this->assertInstanceOf(StaffService::class, NepalCan::staff());
    }

    public function test_webhooks_returns_webhook_service(): void
    {
        $this->assertInstanceOf(WebhookService::class, NepalCan::webhooks());
    }

    public function test_client_returns_sdk_client(): void
    {
        $this->assertInstanceOf(Client::class, NepalCan::client());
    }
}
