<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Exceptions\ValidationException;
use OmniCargo\NepalCan\Laravel\Testing\FakeTicketService;
use OmniCargo\NepalCan\Resources\Ticket;
use PHPUnit\Framework\TestCase;

class FakeTicketServiceTest extends TestCase
{
    private FakeTicketService $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeTicketService();
    }

    public function test_create_returns_ticket_from_preset(): void
    {
        $this->fake->addResponse('create', ['ticket' => 1, 'message' => 'Ticket created']);

        $ticket = $this->fake->create('General', 'Need help');

        $this->assertInstanceOf(Ticket::class, $ticket);
        $this->assertSame(1, $ticket->ticketId);
        $this->assertSame('Ticket created', $ticket->message);
    }

    public function test_create_throws_when_no_preset(): void
    {
        $this->expectException(ValidationException::class);
        $this->fake->create('General', 'Need help');
    }

    public function test_create_cod_transfer_returns_ticket(): void
    {
        $this->fake->addResponse('createCodTransfer', ['ticket' => 2, 'message' => 'COD transfer requested']);

        $ticket = $this->fake->createCodTransfer('Nepal Bank', 'Ram', '1234567890');

        $this->assertInstanceOf(Ticket::class, $ticket);
        $this->assertSame(2, $ticket->ticketId);
    }

    public function test_create_cod_transfer_throws_when_no_preset(): void
    {
        $this->expectException(ValidationException::class);
        $this->fake->createCodTransfer('Nepal Bank', 'Ram', '123');
    }

    public function test_close_returns_ticket_from_preset(): void
    {
        $this->fake->addResponse('close', ['ticket' => 1, 'message' => 'Ticket closed']);

        $ticket = $this->fake->close(1);

        $this->assertInstanceOf(Ticket::class, $ticket);
    }

    public function test_close_throws_when_no_preset(): void
    {
        $this->expectException(NotFoundException::class);
        $this->fake->close(999);
    }

    public function test_call_tracking(): void
    {
        $this->assertFalse($this->fake->assertCalled('create'));

        $this->fake->addResponse('create', ['ticket' => 1, 'message' => 'ok']);
        $this->fake->create('General', 'Test');

        $this->assertTrue($this->fake->assertCalled('create'));
        $this->assertSame(1, $this->fake->callCount('create'));
    }

    public function test_reset_clears_state(): void
    {
        $this->fake->addResponse('create', ['ticket' => 1, 'message' => 'ok']);
        $this->fake->create('General', 'Test');

        $this->fake->reset();

        $this->assertFalse($this->fake->assertCalled('create'));
        $this->expectException(ValidationException::class);
        $this->fake->create('General', 'Test');
    }
}
