<?php

namespace App\Models;

use App\Enums\InquiryStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'message',
    'status',
    'admin_reply',
    'replied_at',
])]
class ContactInquiry extends Model
{
    protected function casts(): array
    {
        return [
            'status' => InquiryStatusEnum::class,
            'replied_at' => 'datetime',
        ];
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', InquiryStatusEnum::PENDING);
    }
}