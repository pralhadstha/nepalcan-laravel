<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use OmniCargo\NepalCan\Resources\Webhook;

class NepalCanWebhookReceived
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly Webhook $webhook)
    {
    }
}
