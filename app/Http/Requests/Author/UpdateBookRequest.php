<?php

namespace App\Http\Requests\Author;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class UpdateBookRequest extends FormRequest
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
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string', 'min:10'],
            'price'         => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'cover_image'   => [
                'nullable',
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max(2048),
            ],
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
            'title.required'        => 'Please enter the book title.',
            'title.string'          => 'The book title must be valid text.',
            'title.max'             => 'The book title cannot exceed 255 characters.',

            'description.required'  => 'Please provide a description for your book.',
            'description.string'    => 'The book description must be valid text.',
            'description.min'       => 'The book description must be at least 10 characters long.',

            'price.required'        => 'Please enter the book price.',
            'price.numeric'         => 'The price must be a valid number.',
            'price.min'             => 'The price cannot be negative.',
            'price.max'             => 'The price cannot exceed $9,999.99.',

            'cover_image.image'     => 'The uploaded cover must be a valid image file.',
            'cover_image.mimes'     => 'The cover image must be a JPG, JPEG, PNG, or WEBP file.',
            'cover_image.max'       => 'The cover image size cannot exceed 2 MB.',
        ];
    }
}