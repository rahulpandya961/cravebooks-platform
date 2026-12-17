<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactInquiryRequest extends FormRequest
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
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'message'   => ['required', 'string', 'min:10', 'max:3000'],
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
            'name.required'     => 'Please enter your name.',
            'name.string'       => 'Your name must be valid text.',
            'name.max'          => 'Your name cannot exceed 255 characters.',

            'email.required'    => 'Please enter your email address.',
            'email.string'      => 'The email address must be valid text.',
            'email.lowercase'   => 'The email address must be in lowercase.',
            'email.email'       => 'Please enter a valid email address.',
            'email.max'         => 'The email address cannot exceed 255 characters.',

            'message.required'  => 'Please enter your message.',
            'message.string'    => 'Your message must be valid text.',
            'message.min'       => 'Your message must be at least 10 characters long.',
            'message.max'       => 'Your message cannot exceed 3,000 characters.',
        ];
    }
}