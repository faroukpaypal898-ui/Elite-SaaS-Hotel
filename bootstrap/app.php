<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
        ]);

        $middleware->append(\App\Http\Middleware\ForceHttps::class);
        $middleware->web(append: [
            \App\Http\Middleware\LocaleMiddleware::class,
        ]);

        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'tenant' => \App\Http\Middleware\TenantMiddleware::class,
            'webhook.verify' => \App\Http\Middleware\VerifyWebhookSignature::class,
            'subscribed' => \App\Http\Middleware\EnsureSubscribed::class,
            'guest.auth'   => \App\Http\Middleware\VerifyGuestSession::class,
            'locale'               => \App\Http\Middleware\LocaleMiddleware::class,
            'branch'               => \App\Http\Middleware\ResolveBranch::class,
            'branch.admin'         => \App\Http\Middleware\BranchAdminMiddleware::class,
            'admin.branch_context' => \App\Http\Middleware\SetAdminBranchContext::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        \Sentry\Laravel\Integration::handles($exceptions);

        // Handle POST data too large error gracefully
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'The uploaded file is too large. Maximum allowed size is 128MB.'], 413);
            }
            return back()->withInput()->with('error', 'The uploaded file is too large. Please upload a file smaller than 128MB. For profile photos, keep it under 2MB.');
        });

        // Audit Log: Alert Super Admin on Unauthorized Access
        $exceptions->report(function (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e) {
            if (auth()->check()) {
                \App\Models\ActivityLog::create([
                    'user_id' => auth()->id(),
                    'hotel_id' => auth()->user()->hotel_id,
                    'action' => 'unauthorized_access_attempt',
                    'properties' => [
                        'url' => request()->fullUrl(),
                        'method' => request()->method(),
                        'message' => $e->getMessage()
                    ],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);

                $superAdmins = \App\Models\User::role('Super Admin')->get();
                foreach ($superAdmins as $admin) {
                    $admin->notify(new \App\Notifications\SuperAdminNotification(
                        'Security Alert',
                        'User ' . auth()->user()->name . ' attempted unauthorized access to ' . request()->fullUrl(),
                        'danger'
                    ));
                }
            }
        });
    })->create();
