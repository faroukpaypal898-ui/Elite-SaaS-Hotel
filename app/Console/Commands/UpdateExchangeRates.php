<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateExchangeRates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'currencies:update';
    protected $description = 'Update exchange rates from external API';

    public function handle()
    {
        $this->info('Fetching exchange rates...');

        try {
            $response = \Illuminate\Support\Facades\Http::get('https://api.exchangerate-api.com/v4/latest/USD');
            
            if ($response->successful()) {
                $rates = $response->json()['rates'];
                
                foreach ($rates as $code => $rate) {
                    \App\Models\Currency::where('code', $code)->update([
                        'exchange_rate' => $rate
                    ]);
                }
                
                $this->info('Exchange rates updated successfully.');
            } else {
                $this->error('Failed to fetch rates from API.');
            }
        } catch (\Exception $e) {
            $this->error('An error occurred: ' . $e->getMessage());
        }
    }
}
