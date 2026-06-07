<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseApiController;
use App\Http\Requests\API\AuthRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Throwable;

class AuthController extends BaseApiController
{
    /**
     * Register a new user
     */
    public function register(AuthRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            if (!$user) {
                return $this->error(
                    'Failed to create user account. Please try again later.',
                    500
                );
            }

            $token = $user->createToken('auth-token')->plainTextToken;

            DB::commit();

            return $this->successWithToken(
                token: $token,
                user: new UserResource($user),
                message: 'Registration successful! Welcome aboard.',
                statusCode: 201
            );

        } catch (Throwable $e) {
            DB::rollBack();

            return $this->error(
                'Something went wrong while creating your account. Please try again.',
                500,
                ['detail' => $e->getMessage()]
            );
        }
    }

    /**
     * Login user
     */
    public function login(AuthRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        // Check if user exists
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return $this->error(
                'No account found with this email address.',
                401
            );
        }

        // Check password
        if (!Hash::check($credentials['password'], $user->password)) {
            return $this->error(
                'Incorrect password. Please try again.',
                401
            );
        }

        // Attempt login
        if (!Auth::attempt($credentials)) {
            return $this->unauthorized(
                'Login failed. Invalid credentials.'
            );
        }

        $user  = Auth::user();
        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->successWithToken(
            token: $token,
            user: $user,
            message: 'Login successful! Welcome back.'
        );
    }

    /**
     * Logout user
     */
    public function logout(): JsonResponse
    {
        try {
            auth()->user()->currentAccessToken()->delete();

            return $this->success(null, 'You have been logged out successfully.');

        } catch (Throwable $e) {
            return $this->error(
                'Failed to logout. Please try again.',
                500
            );
        }
    }

    /**
     * Get authenticated user profile
     */
    public function me(): JsonResponse
    {
        return $this->success(
            auth()->user(),
            'User profile retrieved successfully.'
        );
    }
}
