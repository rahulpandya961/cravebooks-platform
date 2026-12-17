<?php

namespace App\Services;

use App\Enums\PromotionStatusEnum;
use App\Models\Book;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PromotionService
{
    public function getPlans(): Collection
    {
        return PromotionPlan::orderBy('price')->get();
    }

    public function getAuthorOrders(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return PromotionOrder::with(['book' => fn ($q) => $q->withTrashed(), 'plan'])->forAuthor($user->id)->latest()->orderByDesc('id')->paginate($perPage);
    }

    public function getAllOrders(): Collection
    {
        return PromotionOrder::with(['author', 'book' => fn ($q) => $q->withTrashed(), 'plan'])
            ->latest()
            ->get();
    }

    public function createOrder(User $user, array $data): PromotionOrder
    {
        $book = Book::forAuthor($user->id)->find($data['book_id']);

        if (! $book) {
            throw ValidationException::withMessages([
                'book_id' => ['You can only promote your own books.'],
            ]);
        }

        $plan = PromotionPlan::findOrFail($data['promotion_plan_id']);

        return PromotionOrder::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'promotion_plan_id' => $plan->id,
            'promotion_date' => $data['promotion_date'],
            'amount' => $plan->price,
            'status' => PromotionStatusEnum::CONFIRMED,
            'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
        ])->load(['book', 'plan', 'author']);
    }

}