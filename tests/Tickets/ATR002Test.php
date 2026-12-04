<?php

namespace Tests\Tickets;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * ATR-002: a file that is not a picture can be uploaded as the item's picture.
 *
 * Run with: php artisan test tests/Tickets/ATR002Test.php
 */
class ATR002Test extends TestCase
{
    use RefreshDatabase;

    private function itemData(UploadedFile $file): array
    {
        return [
            'title' => 'Skolas soma',
            'category' => 'other',
            'location' => 'Garderobe',
            'found_on' => '2026-01-15',
            'image' => $file,
        ];
    }

    public function test_pdf_file_is_rejected_as_picture(): void
    {
        Storage::fake('public');

        $this->post('/items', $this->itemData(
            UploadedFile::fake()->create('scan.pdf', 200, 'application/pdf')
        ))->assertSessionHasErrors('image');

        $this->assertDatabaseCount('items', 0);
    }

    public function test_jpeg_picture_is_accepted(): void
    {
        Storage::fake('public');

        $this->post('/items', $this->itemData(
            UploadedFile::fake()->create('photo.jpg', 200, 'image/jpeg')
        ))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('items', 1);
    }
}
