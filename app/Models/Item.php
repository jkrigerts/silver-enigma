<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    use HasFactory;

    /**
     * Category keys stored in the database and the names shown to users.
     */
    public const CATEGORIES = [
        'clothing' => 'Apģērbs',
        'electronics' => 'Elektronika',
        'keys' => 'Atslēgas',
        'documents' => 'Dokumenti',
        'school' => 'Mācību piederumi',
        'other' => 'Cits',
    ];

    protected $fillable = [
        'title',
        'description',
        'category',
        'location',
        'found_on',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'found_on' => 'date',
        ];
    }

    public function categoryName(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    /**
     * Where the smaller copy of a picture is kept.
     */
    public static function previewPathFor(string $imagePath): string
    {
        return 'items/previews/'.basename($imagePath);
    }

    /**
     * The picture for the list: the smaller copy if there is one, otherwise the original.
     */
    public function listImagePath(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        $preview = self::previewPathFor($this->image_path);

        return Storage::disk('public')->exists($preview) ? $preview : $this->image_path;
    }
}
