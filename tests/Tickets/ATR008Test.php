<?php

namespace Tests\Tickets;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-008: validation messages in Latvian.
 *
 * Run with: php artisan test tests/Tickets/ATR008Test.php
 */
class ATR008Test extends TestCase
{
    use RefreshDatabase;

    public function test_missing_title_gives_a_latvian_message(): void
    {
        $this->post('/items', [
            'title' => '',
            'category' => 'keys',
            'location' => 'Ēdnīca',
            'found_on' => '2026-01-15',
        ])->assertSessionHasErrors(['title' => 'Nosaukums ir obligāts.']);
    }

    public function test_missing_location_gives_a_latvian_message(): void
    {
        $this->post('/items', [
            'title' => 'Atslēgas',
            'category' => 'keys',
            'location' => '',
            'found_on' => '2026-01-15',
        ])->assertSessionHasErrors(['location' => 'Atrašanas vieta ir obligāta.']);
    }
}
