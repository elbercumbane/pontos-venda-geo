<?php

namespace Tests\Feature;

use App\Models\PontoVenda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoberturaTest extends TestCase
{
    use RefreshDatabase;

    public function test_devolve_totais_por_bairro_do_maior_para_o_menor(): void
    {
        PontoVenda::create([
            'nome' => 'Mercearia Baixa 1',
            'categoria' => 'mercearia',
            'bairro' => 'Baixa',
            'latitude' => -25.9692,
            'longitude' => 32.5732,
            'origem' => 'manual',
        ]);
        PontoVenda::create([
            'nome' => 'Banca Baixa 2',
            'categoria' => 'banca',
            'bairro' => 'Baixa',
            'latitude' => -25.9680,
            'longitude' => 32.5720,
            'origem' => 'manual',
        ]);
        PontoVenda::create([
            'nome' => 'Quiosque Polana',
            'categoria' => 'outro',
            'bairro' => 'Polana',
            'latitude' => -25.9620,
            'longitude' => 32.5890,
            'origem' => 'manual',
        ]);

        $response = $this->getJson('/api/cobertura');

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.bairro', 'Baixa')
            ->assertJsonPath('0.total', 2)
            ->assertJsonPath('1.bairro', 'Polana')
            ->assertJsonPath('1.total', 1);
    }
}
