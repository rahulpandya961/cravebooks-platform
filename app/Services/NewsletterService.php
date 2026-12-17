<?php

namespace App\Services;

use App\Models\NewsletterSubscriber;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NewsletterService
{
    public function subscribe(string $email): NewsletterSubscriber
    {
        return NewsletterSubscriber::create(['email' => $email]);
    }

    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return NewsletterSubscriber::latest()->orderByDesc('id')->paginate($perPage);
    }
}