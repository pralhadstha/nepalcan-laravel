<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Testing;

use OmniCargo\NepalCan\Exceptions\WebhookException;
use OmniCargo\NepalCan\Resources\Webhook;

class FakeWebhookService
{
    /** @var array<string, list<array<string, mixed>>> */
    private array $responses = [];

    /** @var array<string, list<array<string, mixed>>> */
    private array $calls = [];

    /** @var list<bool> */
    private array $userAgentResponses = [];

    /**
     * @param array<string, mixed> $response
     */
    public function addResponse(string $method, array $response): self
    {
        $this->responses[$method][] = $response;

        return $this;
    }

    public function addUserAgentResponse(bool $isValid): self
    {
        $this->userAgentResponses[] = $isValid;

        return $this;
    }

    public function assertCalled(string $method): bool
    {
        return isset($this->calls[$method]) && count($this->calls[$method]) > 0;
    }

    public function callCount(string $method): int
    {
        return count($this->calls[$method] ?? []);
    }

    public function reset(): void
    {
        $this->calls = [];
        $this->responses = [];
        $this->userAgentResponses = [];
    }

    public function parse(string $payload): Webhook
    {
        $this->recordCall('parse', ['payload' => $payload]);

        $response = $this->getResponse('parse');

        if ($response === null) {
            throw WebhookException::invalidPayload('No fake response configured for parse');
        }

        return Webhook::fromArray($response);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function parseFromArray(array $data): Webhook
    {
        $this->recordCall('parseFromArray', ['data' => $data]);

        $response = $this->getResponse('parseFromArray');

        if ($response === null) {
            throw WebhookException::invalidPayload('No fake response configured for parseFromArray');
        }

        return Webhook::fromArray($response);
    }

    public function isValidUserAgent(string $userAgent): bool
    {
        $this->recordCall('isValidUserAgent', ['userAgent' => $userAgent]);

        if (empty($this->userAgentResponses)) {
            return true;
        }

        return array_shift($this->userAgentResponses);
    }

    /**
     * @param array<string, mixed> $args
     */
    private function recordCall(string $method, array $args): void
    {
        $this->calls[$method][] = $args;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function getResponse(string $method): ?array
    {
        if (empty($this->responses[$method])) {
            return null;
        }

        return array_shift($this->responses[$method]);
    }
}
