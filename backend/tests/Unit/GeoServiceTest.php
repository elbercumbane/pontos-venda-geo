<?php

namespace Tests\Unit;

use App\Services\GeoService;
use PHPUnit\Framework\TestCase;

class GeoServiceTest extends TestCase
{
    public function test_distancia_para_o_mesmo_ponto_e_zero(): void
    {
        $geo = new GeoService;

        $this->assertEqualsWithDelta(
            0.0,
            $geo->distanciaKm(-25.9692, 32.5732, -25.9692, 32.5732),
            0.0001
        );
    }

    public function test_haversine_calcula_distancia_conhecida_em_km(): void
    {
        $geo = new GeoService;

        // Cerca de 1 km a norte: 1 grau de latitude ≈ 111.19 km.
        $distancia = $geo->distanciaKm(-25.9692, 32.5732, -25.9602, 32.5732);

        $this->assertEqualsWithDelta(1.0, $distancia, 0.05);
    }

    public function test_bounding_box_envolve_o_raio_pedido(): void
    {
        $geo = new GeoService;
        $lat = -25.9692;
        $lng = 32.5732;
        $raioKm = 2.0;

        $box = $geo->boundingBox($lat, $lng, $raioKm);

        $this->assertLessThan($lat, $box['min_lat']);
        $this->assertGreaterThan($lat, $box['max_lat']);
        $this->assertLessThan($lng, $box['min_lng']);
        $this->assertGreaterThan($lng, $box['max_lng']);

        $this->assertLessThanOrEqual(
            $raioKm + 0.01,
            $geo->distanciaKm($lat, $lng, $box['max_lat'], $lng)
        );
        $this->assertGreaterThan(
            $raioKm,
            $geo->distanciaKm($lat, $lng, $box['max_lat'] + 0.01, $lng)
        );
    }
}
