<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Please enter your full name.',
            'name.string'        => 'Your name must be valid text.',
            'name.max'           => 'Your name cannot exceed 255 characters.',

            'email.required'     => 'Please enter your email address.',
            'email.string'       => 'The email address must be valid text.',
            'email.email'        => 'Please enter a valid email address.',
            'email.lowercase'    => 'The email address must be in lowercase.',
            'email.max'          => 'The email address cannot exceed 255 characters.',
            'email.unique'       => 'An account with this email address already exists.',

            'password.required'  => 'Please enter a password.',
            'password.string'    => 'The password must be valid text.',
            'password.min'       => 'Your password must be at least 8 characters long.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }
}