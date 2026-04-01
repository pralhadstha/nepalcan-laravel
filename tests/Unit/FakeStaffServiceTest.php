<?php

declare(strict_types=1);

namespace OmniCargo\NepalCan\Laravel\Tests\Unit;

use OmniCargo\NepalCan\Laravel\Testing\FakeStaffService;
use PHPUnit\Framework\TestCase;

class FakeStaffServiceTest extends TestCase
{
    private FakeStaffService $fake;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fake = new FakeStaffService();
    }

    public function test_list_returns_preset_data(): void
    {
        $this->fake->addResponse('list', [
            'count' => 2,
            'next' => null,
            'previous' => null,
            'results' => [
                ['id' => 1, 'name' => 'Ram', 'email' => 'ram@test.com', 'phone' => '9800000001'],
                ['id' => 2, 'name' => 'Shyam', 'email' => 'shyam@test.com', 'phone' => '9800000002'],
            ],
        ]);

        $result = $this->fake->list(search: 'ram');

        $this->assertSame(2, $result['count']);
        $this->assertCount(2, $result['results']);
    }

    public function test_list_returns_default_when_no_preset(): void
    {
        $result = $this->fake->list();

        $this->assertSame(['count' => 0, 'next' => null, 'previous' => null, 'results' => []], $result);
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
        $this->fake->addResponse('list', ['count' => 1, 'results' => []]);
        $this->fake->list();

        $this->fake->reset();

        $this->assertFalse($this->fake->assertCalled('list'));
        $result = $this->fake->list();
        $this->assertSame(0, $result['count']);
    }
}
