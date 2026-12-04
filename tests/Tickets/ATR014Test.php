<?php

namespace Tests\Tickets;

use Composer\InstalledVersions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * ATR-014: intervention/image is two major versions behind. Update it to the current
 * major version (4) and keep the smaller list pictures (previews) working.
 *
 * Run with: php artisan test tests/Tickets/ATR014Test.php
 */
class ATR014Test extends TestCase
{
    use RefreshDatabase;

    public function test_intervention_image_version_4_is_installed(): void
    {
        $version = InstalledVersions::getVersion('intervention/image');

        $this->assertTrue(
            version_compare($version, '4.0.0.0', '>='),
            "intervention/image is $version, expected version 4 or newer."
        );
    }

    public function test_uploaded_picture_gets_a_preview_at_most_800_px_wide(): void
    {
        Storage::fake('public');

        $this->post('/items', [
            'title' => 'Skolas soma',
            'category' => 'other',
            'location' => 'Garderobe',
            'found_on' => '2026-01-15',
            'image' => UploadedFile::fake()->image('photo.jpg', 1600, 1200),
        ])->assertSessionHasNoErrors();

        $files = Storage::disk('public')->files('items/previews');
        $this->assertCount(1, $files, 'No preview was made in items/previews.');

        [$width, $height] = getimagesize(Storage::disk('public')->path($files[0]));
        $this->assertSame(800, $width);
        $this->assertSame(600, $height);
    }
}
