<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'image',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    /**
     * Determine if the product has an uploaded image.
     */
    public function hasImage(): bool
    {
        return $this->image !== null;
    }

    /**
     * Get the public URL of the product image, if any.
     */
    public function imageUrl(): ?string
    {
        return $this->hasImage() ? Storage::disk('public')->url($this->image) : null;
    }

    /**
     * Delete the product's image from storage.
     */
    public function deleteImage(): void
    {
        if ($this->hasImage()) {
            Storage::disk('public')->delete($this->image);
        }
    }
}
