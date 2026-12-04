<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-003: search shows an error page on the client's site.
 *
 * Run with: php artisan test tests/Tickets/ATR003Test.php
 */
class ATR003Test extends TestCase
{
    use RefreshDatabase;

    public function test_search_works_when_an_old_item_has_no_title(): void
    {
        Item::factory()->create(['title' => null]);
        Item::factory()->create(['title' => 'Melni cimdi']);

        $this->get('/items?q=cimdi')
            ->assertOk()
            ->assertSee('Melni cimdi');
    }
}
