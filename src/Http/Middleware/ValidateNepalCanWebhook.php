<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateNepalCanWebhook
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!config('nepalcan.webhook.validate_user_agent', true)) {
            return $next($request);
        }

        $userAgent = $request->userAgent() ?? '';

        if (!str_starts_with($userAgent, 'NCM-Webhook/')) {
            abort(403, 'Invalid webhook source.');
        }

        return $next($request);
    }
}
