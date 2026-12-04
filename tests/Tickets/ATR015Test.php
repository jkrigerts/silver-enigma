<?php

namespace Tests\Tickets;

use App\Models\Item;
use Composer\InstalledVersions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-015: composer audit reports security advisories for dompdf/dompdf.
 * Update it to a version without advisories and keep the printable list working.
 *
 * Run with: php artisan test tests/Tickets/ATR015Test.php
 */
class ATR015Test extends TestCase
{
    use RefreshDatabase;

    public function test_dompdf_has_no_known_advisories(): void
    {
        $version = InstalledVersions::getVersion('dompdf/dompdf');

        $this->assertTrue(
            version_compare($version, '3.1.6.0', '>='),
            "dompdf/dompdf is $version; versions below 3.1.6 have published security advisories."
        );
    }

    public function test_printable_list_is_still_a_pdf_with_latvian_letters(): void
    {
        Item::factory()->create(['title' => 'Šalle, zili svītrota']);

        $response = $this->get('/items/print')->assertOk();

        $this->assertStringStartsWith('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
