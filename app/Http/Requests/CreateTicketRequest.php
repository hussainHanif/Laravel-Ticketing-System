<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * CreateTicketRequest
 * 
 * Validates ticket creation requests from public users.
 * Ensures all required fields are present and valid.
 * 
 * @package App\Http\Requests
 */
class CreateTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Public users can create tickets without authentication.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
            'ticketable_type' => [
                'required',
                'string',
                Rule::in([
                    \App\Models\Project::class,
                    \App\Models\Donation::class,
                ]),
            ],
            'ticketable_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $type = $this->input('ticketable_type');
                    if ($type && !$type::find($value)) {
                        $fail("The selected {$attribute} is invalid.");
                    }
                },
            ],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:5120'], // Max 5MB per image
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_name.required' => 'Your name is required.',
            'user_email.required' => 'Your email address is required.',
            'user_email.email' => 'Please provide a valid email address.',
            'message.required' => 'A message is required.',
            'message.min' => 'The message must be at least 10 characters long.',
            'ticketable_type.required' => 'Please select whether this ticket is for a project or donation.',
            'ticketable_type.in' => 'Invalid selection. Please choose either project or donation.',
            'ticketable_id.required' => 'Please select a project or donation.',
            'images.max' => 'You can upload a maximum of 5 images.',
            'images.*.image' => 'Each file must be an image.',
            'images.*.mimes' => 'Images must be in JPEG, PNG, JPG, or GIF format.',
            'images.*.max' => 'Each image must not exceed 5MB.',
        ];
    }
}
