<?php

namespace App\Exceptions;

use App\Traits\HasApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class APIExceptionHandler
{
    use HasApiResponses;

    public function handle(Request $request, Throwable $exception): ?JsonResponse
    {
        if (!($request->expectsJson() || $request->is('api/*'))) {
            return null; // Let Laravel handle non-API requests
        }

        \Illuminate\Support\Facades\Log::info($request->path());
        \Illuminate\Support\Facades\Log::info($request->method());

        return match (true) {
            $exception instanceof ValidationException =>
                $this->validationError($exception->errors()),

            $exception instanceof AuthenticationException =>
                $this->unauthorized('Unauthenticated. Please login first.'),

            $exception instanceof ModelNotFoundException =>
                $this->notFound('Resource not found'),

            $exception instanceof NotFoundHttpException =>
                $this->notFound('API endpoint not found'),

            $exception instanceof MethodNotAllowedHttpException =>
                $this->error('HTTP method not allowed', 405),

            default =>
                $this->error('Internal server error', 500),
        };
    }
}
