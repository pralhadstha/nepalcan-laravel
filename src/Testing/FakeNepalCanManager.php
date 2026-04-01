<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Testing;

use BadMethodCallException;
use OmniCargo\NepalCan\Client;

class FakeNepalCanManager
{
    private ?FakeTrackingService $trackingService = null;

    private ?FakeShipmentService $shipmentService = null;

    private ?FakeRateService $rateService = null;

    private ?FakeBranchService $branchService = null;

    private ?FakeTicketService $ticketService = null;

    private ?FakeStaffService $staffService = null;

    private ?FakeWebhookService $webhookService = null;

    public function tracking(): FakeTrackingService
    {
        return $this->trackingService ??= new FakeTrackingService();
    }

    public function shipments(): FakeShipmentService
    {
        return $this->shipmentService ??= new FakeShipmentService();
    }

    public function rates(): FakeRateService
    {
        return $this->rateService ??= new FakeRateService();
    }

    public function branches(): FakeBranchService
    {
        return $this->branchService ??= new FakeBranchService();
    }

    public function tickets(): FakeTicketService
    {
        return $this->ticketService ??= new FakeTicketService();
    }

    public function staff(): FakeStaffService
    {
        return $this->staffService ??= new FakeStaffService();
    }

    public function webhooks(): FakeWebhookService
    {
        return $this->webhookService ??= new FakeWebhookService();
    }

    public function client(): Client
    {
        throw new BadMethodCallException('Not implemented in fake');
    }
}
