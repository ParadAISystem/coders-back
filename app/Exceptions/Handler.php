<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Throwable;
use App\Helpers\ResponseHelper;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return $this->handleApiException($request, $e);
        }

        return parent::render($request, $e);
    }

    protected function handleApiException($request, Throwable $e): JsonResponse
    {
        if ($e instanceof ValidationException) {
            return ResponseHelper::validationError(
                $e->errors(),
                'Validation failed'
            );
        }

        if ($e instanceof AuthenticationException) {
            return ResponseHelper::unauthorized('Unauthenticated');
        }

        if ($e instanceof NotFoundHttpException) {
            return ResponseHelper::notFound('Resource not found');
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return ResponseHelper::error('Method not allowed', 405);
        }

        if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
            return ResponseHelper::notFound('Resource not found');
        }

        if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
            return ResponseHelper::error(
                $e->getMessage() ?: 'Server error',
                $e->getStatusCode()
            );
        }

        if (config('app.debug')) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTrace(),
            ], 500);
        }

        return ResponseHelper::serverError('Internal server error');
    }
}
