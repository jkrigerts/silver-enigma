<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-009: "Vecākie vispirms" does nothing when a category is chosen.
 *
 * Run with: php artisan test tests/Tickets/ATR009Test.php
 */
class ATR009Test extends TestCase
{
    use RefreshDatabase;

    public function test_oldest_first_works_inside_a_category(): void
    {
        Item::factory()->create(['title' => 'Jaunā atslēga', 'category' => 'keys', 'found_on' => '2026-02-10']);
        Item::factory()->create(['title' => 'Vecā atslēga', 'category' => 'keys', 'found_on' => '2026-01-10']);

        $this->get('/items?category=keys&sort=oldest')
            ->assertOk()
            ->assertSeeInOrder(['Vecā atslēga', 'Jaunā atslēga']);
    }
}
