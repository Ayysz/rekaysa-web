<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\API\BaseApiController;
use App\Http\Requests\API\UserStoreRequest;
use App\Http\Requests\API\UserUpdateRequest;
use Throwable;

class UserController extends BaseApiController
{
    /**
     * Get all users (paginated)
     */
    public function index(Request $request): JsonResponse
    {
        $dataPerPage = $request->validate([
            'data_per_page' => 'sometimes|integer|min:1|max:100',
        ])['data_per_page'] ?? 15;

        $ajax = $request->boolean('ajax');

        $users = User::select([
            'id', 'name', 'email', 'role', 'phone', 'address', 'created_at', 'updated_at'
        ])->latest();

        if ($ajax) {
            return $this->success(
                $users->get(),
                'Users retrieved successfully.'
            );
        }

        return $this->paginated(
            $users->paginate($dataPerPage),
            'Users retrieved successfully.'
        );
    }

    /**
     * Get single user
     */
    public function show(User $user): JsonResponse
    {
        return $this->success(
            new UserResource($user),
            "User {$user->id} retrieved successfully."
        );
    }

    /**
     * Create a new user
     */
    public function store(UserStoreRequest $request): JsonResponse
    {
        try {
            $user = User::create($request->validated());

            return $this->created(
                new UserResource($user),
                'User created successfully.'
            );

        } catch (Throwable $e) {
            return $this->error(
                'Failed to create user. Please try again.',
                500,
                ['detail' => $e->getMessage()]
            );
        }
    }

    /**
     * Update the specified user
     */
    public function update(UserUpdateRequest $request, User $user): JsonResponse
    {
        try {
            $user->update($request->validated());

            return $this->success(
                new UserResource($user->fresh()),
                "User {$user->id} updated successfully."
            );

        } catch (Throwable $e) {
            return $this->error(
                "Failed to update user {$user->id}. Please try again.",
                500,
                ['detail' => $e->getMessage()]
            );
        }
    }

    /**
     * Delete the specified user
     */
    public function destroy(User $user): JsonResponse
    {
        try {
            $user->delete();

            return $this->success(
                null,
                "User {$user->id} deleted successfully."
            );

        } catch (Throwable $e) {
            return $this->error(
                "Failed to delete user {$user->id}. Please try again.",
                500,
                ['detail' => $e->getMessage()]
            );
        }
    }
}
