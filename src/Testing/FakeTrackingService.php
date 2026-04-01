<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Testing;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Resources\OrderStatus;
use OmniCargo\NepalCan\Resources\TrackingDetail;

class FakeTrackingService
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

    public function track(string $trackingId): TrackingDetail
    {
        $this->recordCall('track', ['trackingId' => $trackingId]);

        $response = $this->getResponse('track');

        if ($response === null) {
            throw new NotFoundException('No fake response configured for track');
        }

        return TrackingDetail::fromArray($response);
    }

    /**
     * @return OrderStatus[]
     */
    public function getStatusHistory(int $orderId): array
    {
        $this->recordCall('getStatusHistory', ['orderId' => $orderId]);

        $response = $this->getResponse('getStatusHistory');

        if ($response === null) {
            return [];
        }

        return array_map(
            fn (array $data) => OrderStatus::fromArray($data),
            $response,
        );
    }

    /**
     * @param int[] $orderIds
     * @return array{result: array<mixed>, errors: array<mixed>}
     */
    public function getBulkStatuses(array $orderIds): array
    {
        $this->recordCall('getBulkStatuses', ['orderIds' => $orderIds]);

        $response = $this->getResponse('getBulkStatuses');

        if ($response === null) {
            return ['result' => [], 'errors' => []];
        }

        return $response;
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
