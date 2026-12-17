<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PromotionOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'promotion_date'        => $this->promotion_date?->format('m-d-Y'),
            'amount'                => (float) $this->amount,
            'formatted_amount'      => $this->formatted_amount,
            'status'                => $this->status?->value,
            'payment_reference'     => $this->payment_reference,
            'author'                => $this->whenLoaded('author', fn () => [
                                        'id'    => $this->author->id,
                                        'name'  => $this->author->name,
                                        'email' => $this->author->email,
            ]),
            'book'                  => $this->whenLoaded('book', fn () => [
                                            'id'    => $this->book->id,
                                            'title' => $this->book->title,
            ]),
            'plan'                  => $this->whenLoaded('plan', fn () => [
                                            'id'                => $this->plan->id,
                                            'name'              => $this->plan->name,
                                            'formatted_price'   => $this->plan->formatted_price,
            ]),
            'created_at'            => $this->created_at?->format('m-d-Y'),
        ];
    }
}
