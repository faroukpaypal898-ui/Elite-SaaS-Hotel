<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Hotel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateHotelTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:create {name} {subdomain} {--premium}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new hotel tenant with optional separate database.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $subdomain = strtolower($this->argument('subdomain'));
        $isPremium = $this->option('premium');

        $this->info("Creating hotel: {$name} ({$subdomain})");

        $databaseName = null;

        if ($isPremium) {
            $databaseName = 'tenant_' . Str::slug($subdomain) . '_' . Str::random(4);
            $this->info("Creating separate database: {$databaseName}");
            
            try {
                DB::statement("CREATE DATABASE `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                $this->info("Database created successfully.");
            } catch (\Exception $e) {
                $this->error("Failed to create database: " . $e->getMessage());
                return 1;
            }
        }

        $hotel = Hotel::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'subdomain' => $subdomain,
            'database_name' => $databaseName,
        ]);

        $this->info("Hotel created successfully! ID: {$hotel->id}");

        if ($isPremium) {
            $this->info("Running migrations on tenant database...");
            config(['database.connections.tenant' => array_merge(
                config('database.connections.mysql'),
                ['database' => $databaseName]
            )]);
            
            $this->call('migrate', [
                '--database' => 'tenant',
                '--force' => true,
            ]);
            $this->info("Tenant migrations completed.");
        }

        return 0;
    }
}
