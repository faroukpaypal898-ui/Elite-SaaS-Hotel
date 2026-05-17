<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Hotel;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $subdomain = $request->route('subdomain');
        $hotel = null;

        // Check for Custom Domain first
        // If the host is not localhost, and not the main domain, check custom_domain
        $mainDomain = config('app.domain', 'localhost');
        if ($host !== $mainDomain && $host !== 'localhost' && !str_ends_with($host, '.' . $mainDomain)) {
            $hotel = Hotel::where('custom_domain', $host)->first();
        }

        // If not found by custom domain, fallback to subdomain parameter
        if (!$hotel && $subdomain && $subdomain !== 'admin') {
            $subdomain = strtolower($subdomain);
            
            // Allow resolving inactive hotels for impersonation login or active impersonation sessions
            $isImpersonation = ($request->has('token') && $request->is('impersonate-login')) 
                            || $request->session()->has('impersonating_hotel');

            $query = Hotel::where('subdomain', $subdomain);
            
            if (!$isImpersonation) {
                $query->where('is_active', true);
            }
            
            $hotel = $query->first();
        }

        if ($subdomain && $subdomain !== 'admin' && !$hotel) {
            abort(404, 'Hotel / Tenant not found for this domain/subdomain.');
        }

        if ($hotel) {
            // Bind the tenant to the application container
            app()->instance('tenant', $hotel);
            
            // Database switching for Premium Tier (Separate DB per Tenant)
            if ($hotel->database_name) {
                config(['database.connections.tenant' => [
                    'driver' => 'mysql',
                    'host' => env('DB_HOST', '127.0.0.1'),
                    'port' => env('DB_PORT', '3306'),
                    'database' => $hotel->database_name,
                    'username' => env('DB_USERNAME', 'root'),
                    'password' => env('DB_PASSWORD', ''),
                    'unix_socket' => env('DB_SOCKET', ''),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'prefix_indexes' => true,
                    'strict' => true,
                    'engine' => null,
                    'options' => extension_loaded('pdo_mysql') ? array_filter([
                        \PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
                    ]) : [],
                ]]);
                config(['database.default' => 'tenant']);
                \Illuminate\Support\Facades\DB::purge('tenant');
                \Illuminate\Support\Facades\DB::reconnect('tenant');
            }

            // Tenant-Aware Redis Cache (Prefix by hotel_id)
            config(['cache.prefix' => 'hotel_' . $hotel->id . '_cache_']);

            // Set default URL parameter to avoid breaking all route() calls
            if ($subdomain) {
                \Illuminate\Support\Facades\URL::defaults(['subdomain' => $subdomain]);
                $request->route()->setParameter('subdomain', $subdomain);
                $request->route()->forgetParameter('subdomain');
            }
        }

        return $next($request);
    }
}
