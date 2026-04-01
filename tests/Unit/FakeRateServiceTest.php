<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Exceptions\NotFoundException;
use OmniCargo\NepalCan\Laravel\Testing\FakeRateService;
use OmniCargo\NepalCan\Resources\Rate;
use PHPUnit\Framework\TestCase;

class FakeRateServiceTest extends TestCase
{
    private FakeRateService $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeRateService();
    }

    public function test_calculate_returns_rate_from_preset(): void
    {
        $this->fake->addResponse('calculate', ['charge' => '150']);

        $rate = $this->fake->calculate('Kathmandu', 'Pokhara');

        $this->assertInstanceOf(Rate::class, $rate);
        $this->assertSame('150', $rate->charge);
        $this->assertSame('Kathmandu', $rate->origin);
        $this->assertSame('Pokhara', $rate->destination);
        $this->assertSame('Pickup/Collect', $rate->type);
    }

    public function test_calculate_preserves_type_parameter(): void
    {
        $this->fake->addResponse('calculate', ['charge' => '120']);

        $rate = $this->fake->calculate('Kathmandu', 'Pokhara', 'D2B');

        $this->assertSame('D2B', $rate->type);
    }

    public function test_calculate_throws_when_no_preset(): void
    {
        $this->expectException(NotFoundException::class);
        $this->fake->calculate('Kathmandu', 'Pokhara');
    }

    public function test_call_tracking(): void
    {
        $this->assertFalse($this->fake->assertCalled('calculate'));

        $this->fake->addResponse('calculate', ['charge' => '100']);
        $this->fake->calculate('A', 'B');

        $this->assertTrue($this->fake->assertCalled('calculate'));
        $this->assertSame(1, $this->fake->callCount('calculate'));
    }

    public function test_reset_clears_state(): void
    {
        $this->fake->addResponse('calculate', ['charge' => '100']);
        $this->fake->calculate('A', 'B');

        $this->fake->reset();

        $this->assertFalse($this->fake->assertCalled('calculate'));
        $this->expectException(NotFoundException::class);
        $this->fake->calculate('A', 'B');
    }

    public function test_responses_consumed_in_order(): void
    {
        $this->fake->addResponse('calculate', ['charge' => '100']);
        $this->fake->addResponse('calculate', ['charge' => '200']);

        $first = $this->fake->calculate('A', 'B');
        $second = $this->fake->calculate('C', 'D');

        $this->assertSame('100', $first->charge);
        $this->assertSame('200', $second->charge);
    }
}
