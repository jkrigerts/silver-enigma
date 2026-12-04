<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_list_page_loads(): void
    {
        Item::factory()->create(['title' => 'Green umbrella']);

        $this->get('/items')
            ->assertOk()
            ->assertSee('Green umbrella');
    }

    public function test_item_page_shows_its_title(): void
    {
        $item = Item::factory()->create(['title' => 'Lost calculator']);

        $this->get("/items/{$item->id}")
            ->assertOk()
            ->assertSee('Lost calculator');
    }

    public function test_valid_item_can_be_stored(): void
    {
        $this->post('/items', [
            'title' => 'Red scarf',
            'description' => 'Knitted',
            'category' => 'clothing',
            'location' => 'Cloakroom',
            'found_on' => '2026-01-15',
        ])->assertRedirect();

        $this->assertDatabaseHas('items', ['title' => 'Red scarf', 'location' => 'Cloakroom']);
    }

    public function test_item_without_location_is_rejected(): void
    {
        $this->post('/items', [
            'title' => 'Red scarf',
            'category' => 'clothing',
            'found_on' => '2026-01-15',
        ])->assertSessionHasErrors('location');

        $this->assertDatabaseCount('items', 0);
    }

    public function test_item_can_be_deleted(): void
    {
        $item = Item::factory()->create();

        $this->delete("/items/{$item->id}")->assertRedirect('/items');

        $this->assertDatabaseCount('items', 0);
    }
}
