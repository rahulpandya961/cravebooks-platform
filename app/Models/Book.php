<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'title',
    'slug',
    'description',
    'cover_image',
    'price',
    'is_featured',
])]
class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function promotionOrders(): HasMany
    {
        return $this->hasMany(PromotionOrder::class);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeForAuthor(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->cover_image) {
                return 'https://placehold.co/400x600/e2e8f0/475569?text=' . urlencode($this->title);
            }

            if (str_starts_with($this->cover_image, 'http')) {
                return $this->cover_image;
            }

            return asset('storage/' . $this->cover_image);
        });
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn (): string => '$' . number_format((float) $this->price, 2));
    }
}