<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\SubscribeNewsletterRequest;
use App\Http\Resources\NewsletterSubscriberResource;
use App\Services\NewsletterService;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    public function __construct(private readonly NewsletterService $newsletterService) {}

    public function store(SubscribeNewsletterRequest $request): JsonResponse
    {
        $subscriber = $this->newsletterService->subscribe($request->validated('email'));

        return response()->json([
            'message'   => 'Successfully subscribed to the newsletter!',
            'data'      => new NewsletterSubscriberResource($subscriber),
        ], 201);
    }
}