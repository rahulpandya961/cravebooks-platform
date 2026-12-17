<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreContactInquiryRequest;
use App\Http\Resources\ContactInquiryResource;
use App\Services\ContactInquiryService;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function __construct(private readonly ContactInquiryService $contactService) {}

    public function store(StoreContactInquiryRequest $request): JsonResponse
    {
        $inquiry = $this->contactService->store($request->validated());

        return response()->json([
            'message'   => 'Your message has been sent. We will reply shortly!',
            'data'      => new ContactInquiryResource($inquiry),
        ], 201);
    }
}