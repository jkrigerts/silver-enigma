<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-012: the list shows a wrong number of items.
 *
 * Run with: php artisan test tests/Tickets/ATR012Test.php
 */
class ATR012Test extends TestCase
{
    use RefreshDatabase;

    public function test_number_counts_all_pages_not_only_the_current_one(): void
    {
        Item::factory()->count(30)->create();

        $this->get('/items')->assertOk()->assertSee('Atrasti 30 priekšmeti');
        $this->get('/items?page=3')->assertOk()->assertSee('Atrasti 30 priekšmeti');
    }

    public function test_number_follows_the_category_filter(): void
    {
        Item::factory()->count(15)->create(['category' => 'keys']);
        Item::factory()->count(10)->create(['category' => 'clothing']);

        $this->get('/items?category=keys')->assertOk()->assertSee('Atrasti 15 priekšmeti');
    }

    public function test_one_item_is_written_in_singular(): void
    {
        Item::factory()->create();

        $this->get('/items')->assertOk()->assertSee('Atrasts 1 priekšmets');
    }

    public function test_twenty_one_items_are_written_in_singular(): void
    {
        Item::factory()->count(21)->create();

        $this->get('/items')->assertOk()->assertSee('Atrasts 21 priekšmets');
    }

    public function test_eleven_items_are_written_in_plural(): void
    {
        Item::factory()->count(11)->create();

        $this->get('/items')->assertOk()->assertSee('Atrasti 11 priekšmeti');
    }
}
