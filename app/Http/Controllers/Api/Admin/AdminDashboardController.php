<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReplyInquiryRequest;
use App\Http\Resources\ContactInquiryResource;
use App\Http\Resources\NewsletterSubscriberResource;
use App\Http\Resources\PromotionOrderResource;
use App\Http\Resources\UserResource;
use App\Models\ContactInquiry;
use App\Models\User;
use App\Services\ContactInquiryService;
use App\Services\NewsletterService;
use App\Services\PromotionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly PromotionService $promotionService,
        private readonly ContactInquiryService $contactService,
        private readonly NewsletterService $newsletterService
    ) {}

    public function authors(): AnonymousResourceCollection
    {
        $authors = User::authors()->withCount('books')->latest()->orderByDesc('id')->paginate(10);
        return UserResource::collection($authors);
    }

    public function orders(): AnonymousResourceCollection
    {
        return PromotionOrderResource::collection($this->promotionService->getAllOrders());
    }

    public function inquiries(): AnonymousResourceCollection
    {
        return ContactInquiryResource::collection($this->contactService->getAll());
    }

    public function replyInquiry(ReplyInquiryRequest $request, ContactInquiry $inquiry): JsonResponse
    {
        $updated = $this->contactService->reply($inquiry, $request->validated('reply'));

        return response()->json([
            'message'   => 'Reply sent and inquiry marked as replied.',
            'data'      => new ContactInquiryResource($updated),
        ]);
    }

    public function subscribers(): AnonymousResourceCollection
    {
        return NewsletterSubscriberResource::collection($this->newsletterService->getAll());
    }
}