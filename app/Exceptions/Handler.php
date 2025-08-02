<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use App\Exceptions\PincodeNotFoundException;
use Illuminate\Http\JsonResponse;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }


    public function render($request, Throwable $exception): JsonResponse
    {
     if ($exception instanceof PincodeNotFoundException) {
        return response()->json([
            'status' => false,
            'message' => $exception->getMessage(), 
        ], $exception->getCode() ?: 404);
     }
       return parent::render($request, $exception);
    }
}
