<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class SystemHealthController extends Controller
{
    public function index()
    {
        // PHP & Server Info
        $phpVersion = PHP_VERSION;
        $laravelVersion = app()->version();
        $serverSoftware = request()->server('SERVER_SOFTWARE', 'Unknown');
        $uptime = function_exists('sys_getloadavg') ? sys_getloadavg() : [0, 0, 0];

        // Memory
        $memoryUsage = round(memory_get_usage(true) / 1024 / 1024, 2);
        $memoryPeak = round(memory_get_peak_usage(true) / 1024 / 1024, 2);
        $memoryLimit = ini_get('memory_limit');

        // Database
        $dbDriver = config('database.default');
        $dbPath = config('database.connections.' . $dbDriver . '.database', 'N/A');
        $dbSizeMB = 0;
        $tableCount = 0;

        try {
            if ($dbDriver === 'sqlite' && file_exists($dbPath)) {
                $dbSizeMB = round(filesize($dbPath) / 1024 / 1024, 2);
            }
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            $tableCount = count($tables);
        } catch (\Exception $e) {
            $dbSizeMB = 0;
            $tableCount = 0;
        }

        // Record counts
        $recordCounts = [
            'Hotels'     => DB::table('hotels')->count(),
            'Users'      => DB::table('users')->count(),
            'Bookings'   => DB::table('bookings')->count(),
            'Rooms'      => DB::table('rooms')->count(),
            'Tickets'    => DB::table('support_tickets')->count(),
            'Invoices'   => DB::table('subscription_invoices')->count(),
            'Audit Logs' => DB::table('activity_logs')->count(),
        ];

        // Disk usage
        $storagePath = storage_path();
        $diskFree = @disk_free_space($storagePath);
        $diskTotal = @disk_total_space($storagePath);
        $diskUsedPercent = ($diskTotal && $diskTotal > 0) ? round((1 - $diskFree / $diskTotal) * 100, 1) : 0;
        $diskFreeGB = $diskFree ? round($diskFree / 1024 / 1024 / 1024, 1) : 0;
        $diskTotalGB = $diskTotal ? round($diskTotal / 1024 / 1024 / 1024, 1) : 0;

        // Cache status
        $cacheDriver = config('cache.default');
        $cacheWorks = false;
        try {
            Cache::put('_health_check', true, 10);
            $cacheWorks = Cache::get('_health_check') === true;
            Cache::forget('_health_check');
        } catch (\Exception $e) {
            $cacheWorks = false;
        }

        // Queue status
        $queueDriver = config('queue.default');
        $failedJobs = 0;
        try {
            $failedJobs = DB::table('failed_jobs')->count();
        } catch (\Exception $e) {}

        // PHP Extensions
        $extensions = [
            'PDO'       => extension_loaded('pdo'),
            'OpenSSL'   => extension_loaded('openssl'),
            'Mbstring'  => extension_loaded('mbstring'),
            'Tokenizer' => extension_loaded('tokenizer'),
            'XML'       => extension_loaded('xml'),
            'Ctype'     => extension_loaded('ctype'),
            'JSON'      => extension_loaded('json'),
            'GD'        => extension_loaded('gd'),
            'Curl'      => extension_loaded('curl'),
            'Fileinfo'  => extension_loaded('fileinfo'),
        ];

        return view('admin.superadmin.system-health', compact(
            'phpVersion', 'laravelVersion', 'serverSoftware', 'uptime',
            'memoryUsage', 'memoryPeak', 'memoryLimit',
            'dbDriver', 'dbSizeMB', 'tableCount', 'recordCounts',
            'diskUsedPercent', 'diskFreeGB', 'diskTotalGB',
            'cacheDriver', 'cacheWorks', 'queueDriver', 'failedJobs',
            'extensions'
        ));
    }
}
