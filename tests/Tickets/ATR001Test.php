<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-001: an item can be saved without a title.
 *
 * Run with: php artisan test tests/Tickets/ATR001Test.php
 */
class ATR001Test extends TestCase
{
    use RefreshDatabase;

    public function test_new_item_without_title_is_rejected(): void
    {
        $this->post('/items', [
            'title' => '',
            'category' => 'keys',
            'location' => 'Ēdnīca',
            'found_on' => '2026-01-15',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('items', 0);
    }

    public function test_title_of_spaces_only_is_rejected(): void
    {
        $this->post('/items', [
            'title' => '     ',
            'category' => 'keys',
            'location' => 'Ēdnīca',
            'found_on' => '2026-01-15',
        ])->assertSessionHasErrors('title');
    }

    public function test_title_cannot_be_removed_when_editing(): void
    {
        $item = Item::factory()->create(['title' => 'Atslēgas']);

        $this->put("/items/{$item->id}", [
            'title' => '',
            'category' => $item->category,
            'location' => $item->location,
            'found_on' => '2026-01-15',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseHas('items', ['id' => $item->id, 'title' => 'Atslēgas']);
    }
}
