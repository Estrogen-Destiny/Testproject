<?php
namespace App\Services;

class PingService
{
    public function check(string $url): array
    {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true); // We hebben alleen de headers nodig (sneller)
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        curl_exec($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $latency = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
        curl_close($ch);

        return [
            'online' => ($statusCode >= 200 && $statusCode < 400),
            'status' => $statusCode,
            'latency' => round($latency * 1000), // milliseconden
        ];
    }
}
