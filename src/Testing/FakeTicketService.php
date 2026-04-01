<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Testing;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Exceptions\ValidationException;
use OmniCargo\NepalCan\Resources\Ticket;

class FakeTicketService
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

    public function create(string $ticketType, string $message): Ticket
    {
        $this->recordCall('create', ['ticketType' => $ticketType, 'message' => $message]);

        $response = $this->getResponse('create');

        if ($response === null) {
            throw new ValidationException([], 'No fake response configured for create');
        }

        return Ticket::fromArray($response);
    }

    public function createCodTransfer(string $bankName, string $accountName, string $accountNumber): Ticket
    {
        $this->recordCall('createCodTransfer', [
            'bankName' => $bankName,
            'accountName' => $accountName,
            'accountNumber' => $accountNumber,
        ]);

        $response = $this->getResponse('createCodTransfer');

        if ($response === null) {
            throw new ValidationException([], 'No fake response configured for createCodTransfer');
        }

        return Ticket::fromArray($response);
    }

    public function close(int $ticketId): Ticket
    {
        $this->recordCall('close', ['ticketId' => $ticketId]);

        $response = $this->getResponse('close');

        if ($response === null) {
            throw new NotFoundException('No fake response configured for close');
        }

        return Ticket::fromArray($response);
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
