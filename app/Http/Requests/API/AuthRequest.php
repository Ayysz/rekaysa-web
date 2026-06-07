<?php

namespace App\Http\Requests\API;

use App\Traits\HasApiResponses;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AuthRequest extends FormRequest
{
    use HasApiResponses;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Handle a failed validation attempt — return JSON for API.
     */
    protected function failedValidation(Validator $validator): void
    {
       $routeName = request()->route()->getName();

        $message = match ($routeName) {
            'register' => 'Registration failed. Please check your input.',
            'login'    => 'Login failed. Please check your credentials.',
            default    => 'Validation failed.',
        };

        throw new HttpResponseException(
            $this->validationError($validator->errors(), $message)
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return match (request()->route()->getName()) {
            'register' => $this->rulesRegister(),
            'login' => $this->rulesLogin(),
            default => $this->rulesLogin(),
        };
    }

    private function rulesLogin(): array
    {
        return [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ];
    }

    private function rulesRegister(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return match (request()->route()->getName()) {
            'register' => $this->messagesRegister(),
            'login'    => $this->messagesLogin(),
            default    => $this->messagesLogin(),
        };
    }
    private function messagesLogin(): array
    {
        return [
            'email.required'    => 'Please enter your email address to login.',
            'email.email'       => 'The email format is invalid. Example: user@example.com',
            'email.max'         => 'Email must not exceed 255 characters.',
            'password.required' => 'Please enter your password.',
            'password.min'      => 'Password must be at least 8 characters.',
            'password.string'   => 'Password must be a valid string.',
        ];
    }

    private function messagesRegister(): array
    {
        return [
            // Name
            'name.required' => 'Please enter your full name.',
            'name.string'   => 'Name must be a valid text.',
            'name.max'      => 'Name must not exceed 255 characters.',

            // Email
            'email.required' => 'Please enter your email address.',
            'email.email'    => 'The email format is invalid. Example: user@example.com',
            'email.max'      => 'Email must not exceed 255 characters.',
            'email.unique'   => 'This email is already registered. Try logging in instead.',

            // Password
            'password.required'     => 'Please create a password.',
            'password.string'       => 'Password must be a valid string.',
            'password.min'          => 'Password must be at least 8 characters long.',
            'password.confirmed'    => 'Password confirmation does not match.',

            // Password Confirmation
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.min'      => 'Password confirmation must be at least 8 characters.',
        ];
    }
}
