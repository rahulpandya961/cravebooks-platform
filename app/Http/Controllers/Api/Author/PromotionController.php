<?php

namespace App\Http\Controllers\Api\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\Author\StorePromotionOrderRequest;
use App\Http\Resources\PromotionOrderResource;
use App\Http\Resources\PromotionPlanResource;
use App\Services\PromotionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PromotionController extends Controller
{
    public function __construct(private readonly PromotionService $promotionService) {}

    public function plans(): AnonymousResourceCollection
    {
        return PromotionPlanResource::collection($this->promotionService->getPlans());
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return PromotionOrderResource::collection($this->promotionService->getAuthorOrders($request->user(), 10));
    }

    public function store(StorePromotionOrderRequest $request): JsonResponse
    {
        $order = $this->promotionService->createOrder($request->user(), $request->validated());

        return response()->json([
            'message'   => 'Promotion booked successfully!',
            'data'      => new PromotionOrderResource($order),
        ], 201);
    }
}