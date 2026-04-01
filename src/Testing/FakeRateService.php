<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Testing;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Resources\Rate;

class FakeRateService
{
    /** @var array<string, list<array<string, mixed>>> */
    private array $responses = [];

    /** @var array<string, list<array<string, mixed>>> */
    private array $calls = [];

    /**
     * @param array<string, mixed> $response
     */
    public function addResponse(string $method, array $response): self
    {
        $this->responses[$method][] = $response;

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
    }

    public function calculate(string $origin, string $destination, string $type = 'Pickup/Collect'): Rate
    {
        $this->recordCall('calculate', ['origin' => $origin, 'destination' => $destination, 'type' => $type]);

        $response = $this->getResponse('calculate');

        if ($response === null) {
            throw new NotFoundException('No fake response configured for calculate');
        }

        return Rate::fromArray($response, $origin, $destination, $type);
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
