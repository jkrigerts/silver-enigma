<?php

namespace Tests\Unit;

use App\Models\Item;
use PHPUnit\Framework\TestCase;

/**
 * A unit test checks one small piece of code on its own: no database, no web page.
 * Here: the name of a category that the item pages show to users.
 */
class ItemCategoryNameTest extends TestCase
{
    public function test_known_category_gets_its_latvian_name(): void
    {
        $item = new Item(['category' => 'keys']);

        $this->assertSame('Atslēgas', $item->categoryName());
    }

    public function test_unknown_category_is_shown_as_it_is_stored(): void
    {
        $item = new Item(['category' => 'umbrellas']);

        $this->assertSame('umbrellas', $item->categoryName());
    }
}
