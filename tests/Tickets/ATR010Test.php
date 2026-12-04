<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-010: mark an item as returned to its owner.
 *
 * Run with: php artisan test tests/Tickets/ATR010Test.php
 */
class ATR010Test extends TestCase
{
    use RefreshDatabase;

    public function test_item_can_be_marked_as_returned(): void
    {
        $item = Item::factory()->create();

        $this->patch("/items/{$item->id}/return")
            ->assertRedirect("/items/{$item->id}");

        $this->assertNotNull($item->fresh()->returned_at);
    }

    public function test_returned_item_page_says_so(): void
    {
        $item = Item::factory()->create(['returned_at' => '2026-02-20 10:00:00']);

        $this->get("/items/{$item->id}")
            ->assertOk()
            ->assertSee('Atdots')
            ->assertSee('20.02.2026');
    }

    public function test_item_that_is_not_returned_has_the_button_and_no_mark(): void
    {
        $item = Item::factory()->create();

        $this->get("/items/{$item->id}")
            ->assertOk()
            ->assertSee('Atzīmēt kā atdotu')
            ->assertDontSee('Atdots');
    }

    public function test_list_hides_returned_items_by_default(): void
    {
        Item::factory()->create(['title' => 'Zaļš lietussargs']);
        Item::factory()->create(['title' => 'Sarkana cepure', 'returned_at' => now()]);

        $this->get('/items')
            ->assertOk()
            ->assertSee('Zaļš lietussargs')
            ->assertDontSee('Sarkana cepure');
    }

    public function test_list_can_show_returned_items_too(): void
    {
        Item::factory()->create(['title' => 'Zaļš lietussargs']);
        Item::factory()->create(['title' => 'Sarkana cepure', 'returned_at' => now()]);

        $this->get('/items?show_returned=1')
            ->assertOk()
            ->assertSee('Zaļš lietussargs')
            ->assertSee('Sarkana cepure');
    }
}
