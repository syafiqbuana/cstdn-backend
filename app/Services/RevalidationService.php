<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RevalidationService
{
    public function revalidate(): void
    {
        $url = config('services.revalidation.url');
        $secret = config('services.revalidation.secret');

        if (! $url || ! $secret) {
            Log::warning('Revalidation skipped: REVALIDATION_URL or REVALIDATE_SECRET is not set.');

            return;
        }

        try {
            $response = Http::timeout(5)
                ->retry(2, 200)
                ->post($url, ['secret' => $secret]);

            if ($response->failed()) {
                Log::warning('Revalidation failed.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (Throwable $e) {
            Log::warning('Revalidation request error: '.$e->getMessage());
        }
    }
}
