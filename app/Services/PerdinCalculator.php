<?php

namespace App\Services;

use App\Models\City;

class PerdinCalculator
{
    /**
     * Calculate Haversine distance between two coordinates in km
     */
    public static function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }

    /**
     * Determine the allowance rate and details for a trip
     */
    public static function determineAllowance(City $origin, City $destination): array
    {
        // 1. Luar Negeri (USD 50/day)
        if ($destination->is_foreign) {
            return [
                'rate' => 50.00,
                'currency' => 'USD',
                'description' => 'Khusus Luar Negeri (USD 50 / Hari)'
            ];
        }

        // Calculate distance
        $distance = self::calculateDistance(
            $origin->latitude,
            $origin->longitude,
            $destination->latitude,
            $destination->longitude
        );

        // 2. Distance <= 60km (Rp 0/day)
        if ($distance <= 60) {
            return [
                'rate' => 0.00,
                'currency' => 'IDR',
                'description' => 'Jarak 0 - 60km (Rp 0)'
            ];
        }

        // 3. Above 60km but same province (Rp 200,000/day)
        if ($origin->province === $destination->province) {
            return [
                'rate' => 200000.00,
                'currency' => 'IDR',
                'description' => 'Diatas 60km, Dalam Satu Provinsi (Rp 200.000 / Hari)'
            ];
        }

        // 4. Above 60km, different province but same island (Rp 250,000/day)
        if ($origin->island === $destination->island) {
            return [
                'rate' => 250000.00,
                'currency' => 'IDR',
                'description' => 'Diatas 60km, Luar Provinsi, Satu Pulau (Rp 250.000 / Hari)'
            ];
        }

        // 5. Above 60km, different province and different island (Rp 300,000/day)
        return [
            'rate' => 300000.00,
            'currency' => 'IDR',
            'description' => 'Diatas 60km, Luar Provinsi, Luar Pulau (Rp 300.000 / Hari)'
        ];
    }
}
