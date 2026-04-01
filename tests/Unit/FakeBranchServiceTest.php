<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Laravel\Testing\FakeBranchService;
use OmniCargo\NepalCan\Resources\Branch;
use PHPUnit\Framework\TestCase;

class FakeBranchServiceTest extends TestCase
{
    private FakeBranchService $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeBranchService();
    }

    public function test_list_returns_branches_from_preset(): void
    {
        $this->fake->addResponse('list', [
            ['id' => 1, 'name' => 'Kathmandu Branch', 'phone' => '01-1234567', 'district' => 'Kathmandu', 'region' => 'Bagmati', 'covered_areas' => ['Tinkune', 'Baneshwor']],
            ['id' => 2, 'name' => 'Pokhara Branch', 'phone' => '061-123456', 'district' => 'Kaski', 'region' => 'Gandaki', 'covered_areas' => ['Lakeside']],
        ]);

        $branches = $this->fake->list();

        $this->assertCount(2, $branches);
        $this->assertInstanceOf(Branch::class, $branches[0]);
        $this->assertSame('Kathmandu Branch', $branches[0]->name);
        $this->assertSame('Pokhara Branch', $branches[1]->name);
    }

    public function test_list_returns_empty_when_no_preset(): void
    {
        $this->assertSame([], $this->fake->list());
    }

    public function test_call_tracking(): void
    {
        $this->assertFalse($this->fake->assertCalled('list'));

        $this->fake->list();

        $this->assertTrue($this->fake->assertCalled('list'));
        $this->assertSame(1, $this->fake->callCount('list'));
    }

    public function test_reset_clears_state(): void
    {
        $this->fake->addResponse('list', [['id' => 1, 'name' => 'Test']]);
        $this->fake->list();

        $this->fake->reset();

        $this->assertFalse($this->fake->assertCalled('list'));
        $this->assertSame([], $this->fake->list());
    }
}
