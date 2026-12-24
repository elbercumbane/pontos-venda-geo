<?php

namespace Tests\Feature;

use App\Models\PontoVenda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PontosProximosTest extends TestCase
{
    use RefreshDatabase;

    public function test_devolve_ponto_dentro_do_raio_e_exclui_ponto_fora(): void
    {
        $dentro = PontoVenda::create([
            'nome' => 'Mercearia Perto',
            'categoria' => 'mercearia',
            'bairro' => 'Baixa',
            'latitude' => -25.9680,
            'longitude' => 32.5732,
            'origem' => 'manual',
        ]);

        PontoVenda::create([
            'nome' => 'Mercearia Longe',
            'categoria' => 'mercearia',
            'bairro' => 'Baixa',
            'latitude' => -25.9000,
            'longitude' => 32.5732,
            'origem' => 'manual',
        ]);

        $response = $this->getJson('/api/pontos/proximos?lat=-25.9692&lng=32.5732&raio_km=1');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $dentro->id)
            ->assertJsonPath('0.nome', 'Mercearia Perto');

        $distancia = $response->json('0.distancia_km');
        $this->assertIsNumeric($distancia);
        $this->assertLessThanOrEqual(1, $distancia);
        $this->assertEquals(round((float) $distancia, 3), (float) $distancia);
    }
}
