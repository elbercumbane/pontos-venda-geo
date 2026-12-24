<?php

namespace App\Services;

class GeoService
{
    public const RAIO_TERRA_KM = 6371;

    /**
     * Distância Haversine entre dois pontos, em quilómetros.
     */
    public function distanciaKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLng = deg2rad($lng2 - $lng1);

        $a = sin($deltaLat / 2) ** 2
            + cos($lat1Rad) * cos($lat2Rad) * sin($deltaLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::RAIO_TERRA_KM * $c;
    }

    /**
     * Rectângulo geográfico que contém o círculo de pesquisa.
     *
     * @return array{min_lat: float, max_lat: float, min_lng: float, max_lng: float}
     */
    public function boundingBox(float $lat, float $lng, float $raioKm): array
    {
        $latDelta = rad2deg($raioKm / self::RAIO_TERRA_KM);
        $cosLat = cos(deg2rad($lat));
        $lngDelta = $cosLat == 0.0
            ? 180.0
            : rad2deg($raioKm / self::RAIO_TERRA_KM / $cosLat);

        return [
            'min_lat' => $lat - $latDelta,
            'max_lat' => $lat + $latDelta,
            'min_lng' => $lng - $lngDelta,
            'max_lng' => $lng + $lngDelta,
        ];
    }
}
