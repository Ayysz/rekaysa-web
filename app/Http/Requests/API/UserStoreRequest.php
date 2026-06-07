<?php

namespace App\Http\Requests\API;

use App\Traits\HasApiResponses;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UserStoreRequest extends FormRequest
{
    use HasApiResponses;

    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            $this->validationError($validator->errors(), 'Failed to create user. Please check your input.')
        );
    }

    public function rules(): array
    {
        return [
            'name'                  => 'required|string|max:255',
            'email'                 => ['required', 'email', 'max:255', Rule::unique('users')],
            'password'              => 'nullable|required|string|min:8',
            'phone'                 => 'nullable|string|max:20',
            'address'               => 'nullable|string|max:225',
            'role'                  => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                  => 'Please enter the user\'s full name.',
            'name.max'                       => 'Name must not exceed 255 characters.',
            'email.required'                 => 'Please provide an email address.',
            'email.email'                    => 'Please enter a valid email address.',
            'email.max'                      => 'Email must not exceed 255 characters.',
            'email.unique'                   => 'This email is already taken by another user.',
            'password.required'              => 'Password is required.',
            'password.min'                   => 'Password must be at least 8 characters.',
            'phone.max'                      => 'Phone number must not exceed 20 characters.',
            'address.max'                    => 'Address must not exceed 225 characters.',
        ];
    }
}
