<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use OmniCargo\NepalCan\Client;
use OmniCargo\NepalCan\Services\BranchService;
use OmniCargo\NepalCan\Services\RateService;
use OmniCargo\NepalCan\Services\ShipmentService;
use OmniCargo\NepalCan\Services\StaffService;
use OmniCargo\NepalCan\Services\TicketService;
use OmniCargo\NepalCan\Services\TrackingService;
use OmniCargo\NepalCan\Services\WebhookService;

/**
 * @method static ShipmentService shipments()
 * @method static TrackingService tracking()
 * @method static RateService rates()
 * @method static BranchService branches()
 * @method static TicketService tickets()
 * @method static StaffService staff()
 * @method static WebhookService webhooks()
 * @method static Client client()
 *
 * @see \OmniCargo\NepalCan\Laravel\NepalCanManager
 */
class NepalCan extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'nepalcan';
    }
}
