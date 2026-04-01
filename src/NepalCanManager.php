<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel;

use OmniCargo\NepalCan\Client;
use OmniCargo\NepalCan\Services\BranchService;
use OmniCargo\NepalCan\Services\RateService;
use OmniCargo\NepalCan\Services\ShipmentService;
use OmniCargo\NepalCan\Services\StaffService;
use OmniCargo\NepalCan\Services\TicketService;
use OmniCargo\NepalCan\Services\TrackingService;
use OmniCargo\NepalCan\Services\WebhookService;

class NepalCanManager
{
    public function __construct(private readonly Client $client)
    {
    }

    public function shipments(): ShipmentService
    {
        return $this->client->shipments;
    }

    public function tracking(): TrackingService
    {
        return $this->client->tracking;
    }

    public function rates(): RateService
    {
        return $this->client->rates;
    }

    public function branches(): BranchService
    {
        return $this->client->branches;
    }

    public function tickets(): TicketService
    {
        return $this->client->tickets;
    }

    public function staff(): StaffService
    {
        return $this->client->staff;
    }

    public function webhooks(): WebhookService
    {
        return $this->client->webhooks;
    }

    public function client(): Client
    {
        return $this->client;
    }
}
