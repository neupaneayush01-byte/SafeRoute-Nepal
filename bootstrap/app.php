<?php

use App\Http\Middleware\EnsureAccountIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', EnsureAccountIsActive::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        /*
         * Replace only completed HTTP 5xx responses with the branded page.
         * Do not intercept ValidationException, AuthenticationException,
         * AuthorizationException, or other exceptions before Laravel has
         * converted them into their normal redirects / validation responses.
         */
        $exceptions->respond(function (Response $response): Response {
            if (
                $response->getStatusCode() >= 500
                && !request()->expectsJson()
                && !request()->is('api/*')
            ) {
                return response()->view(
                    'errors.500',
                    [],
                    $response->getStatusCode()
                );
            }

            return $response;
        });
    })->create();
