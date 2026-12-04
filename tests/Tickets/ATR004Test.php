<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-004: search does not find titles with Latvian capital letters.
 *
 * Run with: php artisan test tests/Tickets/ATR004Test.php
 */
class ATR004Test extends TestCase
{
    use RefreshDatabase;

    public function test_small_letters_find_a_title_with_a_capital_latvian_letter(): void
    {
        Item::factory()->create(['title' => 'Šalle, zila']);

        $this->get('/items?q=' . urlencode('šalle'))
            ->assertOk()
            ->assertSee('Šalle, zila');
    }

    public function test_capital_letters_find_a_title_with_small_letters(): void
    {
        Item::factory()->create(['title' => 'Zaļa ķemme']);

        $this->get('/items?q=' . urlencode('ĶEMME'))
            ->assertOk()
            ->assertSee('Zaļa ķemme');
    }
}
