<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $modulesPath = base_path('modules');

        if (!File::exists($modulesPath)) {
            File::makeDirectory($modulesPath, 0755, true);
        }

        $modules = File::directories($modulesPath);

        foreach ($modules as $module) {
            $moduleName = basename($module);
            $serviceProvider = "Modules\\{$moduleName}\\Providers\\{$moduleName}ServiceProvider";

            if (class_exists($serviceProvider)) {
                $this->app->register($serviceProvider);
            }

            // Automatically load migrations if they exist
            if (File::exists($module . '/Database/Migrations')) {
                $this->loadMigrationsFrom($module . '/Database/Migrations');
            }

            // Automatically load routes if they exist
            if (File::exists($module . '/Routes/web.php')) {
                $this->loadRoutesFrom($module . '/Routes/web.php');
            }

            if (File::exists($module . '/Routes/api.php')) {
                $this->loadRoutesFrom($module . '/Routes/api.php');
            }
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
