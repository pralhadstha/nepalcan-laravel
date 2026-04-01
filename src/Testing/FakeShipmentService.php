<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Testing;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Exceptions\ValidationException;
use OmniCargo\NepalCan\Resources\Order;
use OmniCargo\NepalCan\Resources\OrderComment;

class FakeShipmentService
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

    /**
     * @param array<string, mixed> $params
     */
    public function create(array $params): Order
    {
        $this->recordCall('create', ['params' => $params]);

        $response = $this->getResponse('create');

        if ($response === null) {
            throw new ValidationException([], 'No fake response configured for create');
        }

        return Order::fromArray($response);
    }

    public function find(int $orderId): Order
    {
        $this->recordCall('find', ['orderId' => $orderId]);

        $response = $this->getResponse('find');

        if ($response === null) {
            throw new NotFoundException('No fake response configured for find');
        }

        return Order::fromArray($response);
    }

    /**
     * @return OrderComment[]
     */
    public function getComments(int $orderId): array
    {
        $this->recordCall('getComments', ['orderId' => $orderId]);

        $response = $this->getResponse('getComments');

        if ($response === null) {
            return [];
        }

        return array_map(
            fn (array $data) => OrderComment::fromArray($data),
            $response,
        );
    }

    /**
     * @return OrderComment[]
     */
    public function getBulkComments(): array
    {
        $this->recordCall('getBulkComments', []);

        $response = $this->getResponse('getBulkComments');

        if ($response === null) {
            return [];
        }

        return array_map(
            fn (array $data) => OrderComment::fromArray($data),
            $response,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function addComment(int $orderId, string $comment): array
    {
        $this->recordCall('addComment', ['orderId' => $orderId, 'comment' => $comment]);

        return $this->getResponse('addComment') ?? ['status' => 'ok'];
    }

    /**
     * @return array<string, mixed>
     */
    public function returnOrder(int $orderId, ?string $comment = null): array
    {
        $this->recordCall('returnOrder', ['orderId' => $orderId, 'comment' => $comment]);

        return $this->getResponse('returnOrder') ?? ['status' => 'ok'];
    }

    /**
     * @return array<string, mixed>
     */
    public function createExchange(int $orderId): array
    {
        $this->recordCall('createExchange', ['orderId' => $orderId]);

        return $this->getResponse('createExchange') ?? ['status' => 'ok'];
    }

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function redirect(int $orderId, array $params): array
    {
        $this->recordCall('redirect', ['orderId' => $orderId, 'params' => $params]);

        return $this->getResponse('redirect') ?? ['status' => 'ok'];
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
