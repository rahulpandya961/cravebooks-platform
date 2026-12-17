<?php

namespace App\Models;

use App\Enums\PromotionStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'book_id',
    'promotion_plan_id',
    'promotion_date',
    'amount',
    'status',
    'payment_reference',
])]
class PromotionOrder extends Model
{
    protected function casts(): array
    {
        return [
            'promotion_date' => 'date',
            'amount' => 'decimal:2',
            'status' => PromotionStatusEnum::class,
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PromotionPlan::class, 'promotion_plan_id');
    }

    public function scopeForAuthor(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    protected function formattedAmount(): Attribute
    {
        return Attribute::get(fn (): string => '$' . number_format((float) $this->amount, 2));
    }
}