<?php

namespace App\Http\Requests\Author;

use App\Models\Book;
use App\Models\PromotionPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePromotionOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'book_id'           => ['required', 'integer', Rule::exists(Book::class, 'id')->withoutTrashed()],
            'promotion_plan_id' => ['required', 'integer', Rule::exists(PromotionPlan::class, 'id')],
            'promotion_date'    => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'book_id.required'              => 'Please select a book to promote.',
            'book_id.integer'               => 'The selected book is invalid.',
            'book_id.exists'                => 'The selected book could not be found.',

            'promotion_plan_id.required'    => 'Please choose a promotion plan.',
            'promotion_plan_id.integer'     => 'The selected promotion plan is invalid.',
            'promotion_plan_id.exists'      => 'The selected promotion plan does not exist.',

            'promotion_date.required'       => 'Please pick a start date for your promotion.',
            'promotion_date.date'           => 'Please enter a valid promotion date.',
            'promotion_date.after_or_equal' => 'The promotion date must be today or a future date.',
        ];
    }
}