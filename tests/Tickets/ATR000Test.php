<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-000: labels on the item page are swapped.
 *
 * Run with: php artisan test tests/Tickets/ATR000Test.php
 */
class ATR000Test extends TestCase
{
    use RefreshDatabase;

    public function test_labels_on_item_page_match_their_values(): void
    {
        $item = Item::factory()->create([
            'title' => 'Test item',
            'description' => null,
            'location' => 'Sporta zāle',
            'found_on' => '2026-01-15',
        ]);

        $this->get("/items/{$item->id}")
            ->assertOk()
            ->assertSeeInOrder([
                'Atrašanas vieta',
                'Sporta zāle',
                'Atrašanas datums',
                '15.01.2026',
            ]);
    }
}
