<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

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

        // Prevent leaking internal stack traces on JSON/AJAX requests in production
        $this->renderable(function (Throwable $e, $request) {
            if ($request->expectsJson() && !config('app.debug')) {
                if ($e instanceof AuthorizationException) {
                    return response()->json(['message' => 'This action is unauthorized.'], 403);
                }

                if ($e instanceof HttpException) {
                    return response()->json(['message' => $e->getMessage() ?: 'Request could not be completed.'], $e->getStatusCode());
                }
            }
        });
    }
}
