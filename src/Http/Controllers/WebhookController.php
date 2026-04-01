<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniCargo\NepalCan\Laravel\Events\DeliveryCompleted;
use OmniCargo\NepalCan\Laravel\Events\NepalCanWebhookReceived;
use OmniCargo\NepalCan\Laravel\Events\OrderArrived;
use OmniCargo\NepalCan\Laravel\Events\OrderDispatched;
use OmniCargo\NepalCan\Laravel\Events\PickupCompleted;
use OmniCargo\NepalCan\Laravel\Events\SentForDelivery;
use OmniCargo\NepalCan\Services\WebhookService;
use OmniCargo\NepalCan\Webhooks\WebhookEvent;

class WebhookController
{
    private const EVENT_MAP = [
        WebhookEvent::PICKUP_COMPLETED => PickupCompleted::class,
        WebhookEvent::SENT_FOR_DELIVERY => SentForDelivery::class,
        WebhookEvent::ORDER_DISPATCHED => OrderDispatched::class,
        WebhookEvent::ORDER_ARRIVED => OrderArrived::class,
        WebhookEvent::DELIVERY_COMPLETED => DeliveryCompleted::class,
    ];

    public function __construct(private readonly WebhookService $webhookService)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $webhook = $this->webhookService->parseFromArray($request->all());

        event(new NepalCanWebhookReceived($webhook));

        $eventClass = self::EVENT_MAP[$webhook->event] ?? null;

        if ($eventClass !== null) {
            event(new $eventClass($webhook));
        }

        return response()->json(['status' => 'ok']);
    }
}
