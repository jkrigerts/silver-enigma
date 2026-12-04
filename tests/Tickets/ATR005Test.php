<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-005: dates in the list are written in the wrong order.
 *
 * Run with: php artisan test tests/Tickets/ATR005Test.php
 */
class ATR005Test extends TestCase
{
    use RefreshDatabase;

    public function test_list_shows_day_before_month(): void
    {
        Item::factory()->create(['found_on' => '2026-01-15']);

        $this->get('/items')
            ->assertOk()
            ->assertSee('15.01.2026')
            ->assertDontSee('01.15.2026');
    }
}
