<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Testing;

class FakeStaffService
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
     * @return array<string, mixed>
     */
    public function list(?string $search = null, int $page = 1, int $pageSize = 20): array
    {
        $this->recordCall('list', ['search' => $search, 'page' => $page, 'pageSize' => $pageSize]);

        $response = $this->getResponse('list');

        if ($response === null) {
            return ['count' => 0, 'next' => null, 'previous' => null, 'results' => []];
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
