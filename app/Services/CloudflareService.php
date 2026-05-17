<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CloudflareService
{
    protected string $apiKey;
    protected string $email;
    protected string $zoneId;
    protected string $baseUrl = 'https://api.cloudflare.com/client/v4';

    public function __construct()
    {
        $this->apiKey = (string) config('services.cloudflare.api_key', '');
        $this->email = (string) config('services.cloudflare.email', '');
        $this->zoneId = (string) config('services.cloudflare.zone_id', '');
    }

    /**
     * Add a custom hostname to Cloudflare for SaaS.
     */
    public function addCustomHostname(string $hostname): bool
    {
        if (empty($this->apiKey)) {
            Log::warning("CloudflareService: API Key not set. Skipping hostname addition for {$hostname}");
            return true; // Mock success in dev
        }

        $response = Http::withHeaders([
            'X-Auth-Email' => $this->email,
            'X-Auth-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/zones/{$this->zoneId}/custom_hostnames", [
            'hostname' => $hostname,
            'ssl' => [
                'method' => 'http',
                'type' => 'dv',
            ],
        ]);

        if ($response->successful()) {
            Log::info("CloudflareService: Custom hostname {$hostname} added successfully.");
            return true;
        }

        Log::error("CloudflareService: Failed to add hostname {$hostname}. Error: " . $response->body());
        return false;
    }

    /**
     * Remove a custom hostname from Cloudflare.
     */
    public function removeCustomHostname(string $hostname): bool
    {
        if (empty($this->apiKey)) return true;

        // First find the ID of the hostname
        $response = Http::withHeaders([
            'X-Auth-Email' => $this->email,
            'X-Auth-Key' => $this->apiKey,
        ])->get("{$this->baseUrl}/zones/{$this->zoneId}/custom_hostnames", [
            'hostname' => $hostname
        ]);

        if (!$response->successful() || empty($response->json('result'))) {
            return false;
        }

        $id = $response->json('result.0.id');

        $deleteResponse = Http::withHeaders([
            'X-Auth-Email' => $this->email,
            'X-Auth-Key' => $this->apiKey,
        ])->delete("{$this->baseUrl}/zones/{$this->zoneId}/custom_hostnames/{$id}");

        return $deleteResponse->successful();
    }
}
