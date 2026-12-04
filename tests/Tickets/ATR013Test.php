<?php

namespace Tests\Tickets;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-013: the item page shows a QR code that opens the same page on a phone.
 *
 * Acceptance: the QR code is inside an element with id="item-qr", as an <svg> or an <img>.
 *
 * Run with: php artisan test tests/Tickets/ATR013Test.php
 */
class ATR013Test extends TestCase
{
    use RefreshDatabase;

    private function qrBlock(string $html): ?string
    {
        if (! preg_match('/<[^>]+id="item-qr"[^>]*>(.*?)<\/(figure|div|section|span|p)>/s', $html, $match)) {
            return null;
        }

        return $match[1];
    }

    public function test_item_page_has_a_qr_code(): void
    {
        $item = Item::factory()->create(['title' => 'Zaļa šalle']);

        $html = $this->get("/items/{$item->id}")->assertOk()->getContent();
        $block = $this->qrBlock($html);

        $this->assertNotNull($block, 'The item page has no element with id="item-qr".');
        $this->assertMatchesRegularExpression('/<svg|<img/', $block, 'The element id="item-qr" contains no <svg> or <img>.');
    }

    public function test_item_without_a_title_also_has_a_qr_code(): void
    {
        $item = Item::factory()->create(['title' => null]);

        $html = $this->get("/items/{$item->id}")->assertOk()->getContent();

        $this->assertNotNull($this->qrBlock($html));
    }

    public function test_each_item_gets_its_own_qr_code(): void
    {
        $first = Item::factory()->create();
        $second = Item::factory()->create();

        $this->assertNotSame(
            $this->qrBlock($this->get("/items/{$first->id}")->getContent()),
            $this->qrBlock($this->get("/items/{$second->id}")->getContent()),
            'Two different items show the same QR code.'
        );
    }
}
