<?php

namespace App\Http\Requests\API;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use App\Traits\HasApiResponses;

class UserUpdateRequest extends FormRequest
{
    use HasApiResponses;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Handle failed authorization — return JSON
     */
    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            $this->unauthorized('Silahkan login untuk melakukan aksi ini.')
        );
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            $this->validationError($validator->errors(), 'Failed to update user. Please check your input.')
        );
    }

    public function rules(): array
    {
        $userId = $this->route('user'); // get user id from route parameter

        return [
            'name'                  => 'string|max:255',
            'email'                 => ['email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password'              => 'nullable|string|min:8',
            'phone'                 => 'nullable|string|max:20',
            'address'               => 'nullable|string|max:225',
            'role'                  => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.max'                       => 'Name must not exceed 255 characters.',
            'email.email'                    => 'Please enter a valid email address.',
            'email.max'                      => 'Email must not exceed 255 characters.',
            'email.unique'                   => 'This email is already taken by another user.',
            'password.min'                   => 'Password must be at least 8 characters.',
            'phone.max'                      => 'Phone number must not exceed 20 characters.',
            'address.max'                    => 'Address must not exceed 225 characters.',
        ];
    }
}
