<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Hotel;
use App\Services\Analytics\AnalyticsService;
use Carbon\Carbon;

class CalculateDailyMetrics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'metrics:calculate {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate daily hospitality metrics for all hotels';

    /**
     * Execute the console command.
     */
    public function handle(AnalyticsService $service): void
    {
        $dateStr = $this->argument('date') ?? now()->subDay()->toDateString();
        $date = Carbon::parse($dateStr);

        $hotels = Hotel::where('is_active', true)->get();

        $this->info("Calculating metrics for {$date->toDateString()}...");
        
        $bar = $this->output->createProgressBar($hotels->count());

        foreach ($hotels as $hotel) {
            $service->calculateDailyMetrics($hotel, $date);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Successfully calculated metrics for " . $hotels->count() . " hotels.");
    }
}
