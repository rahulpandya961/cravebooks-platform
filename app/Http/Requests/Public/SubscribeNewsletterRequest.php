<?php

namespace App\Http\Requests\Public;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubscribeNewsletterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize inputs before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->email)),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(NewsletterSubscriber::class)],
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
            'email.required'        => 'Please enter your email address to subscribe.',
            'email.string'          => 'The email address must be valid text.',
            'email.lowercase'       => 'The email address must be in lowercase.',
            'email.email'           => 'Please enter a valid email address.',
            'email.max'             => 'The email address cannot exceed 255 characters.',
            'email.unique'          => 'This email is already subscribed to our newsletter.',
        ];
    }
}