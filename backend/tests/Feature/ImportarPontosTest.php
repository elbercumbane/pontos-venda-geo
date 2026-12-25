<?php

namespace Tests\Feature;

use App\Models\PontoVenda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportarPontosTest extends TestCase
{
    use RefreshDatabase;

    public function test_importa_pontos_validos_com_origem_csv(): void
    {
        $response = $this->postJson('/api/pontos/importar', [
            'pontos' => [
                [
                    'nome' => 'Mercearia Importada',
                    'categoria' => 'mercearia',
                    'bairro' => 'Baixa',
                    'contacto' => '841000001',
                    'latitude' => -25.9692,
                    'longitude' => 32.5732,
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('importados', 1)
            ->assertJsonPath('rejeitados', []);

        $this->assertDatabaseHas('pontos_venda', [
            'nome' => 'Mercearia Importada',
            'origem' => 'csv',
        ]);
    }

    public function test_linha_invalida_nao_bloqueia_as_outras(): void
    {
        $response = $this->postJson('/api/pontos/importar', [
            'pontos' => [
                [
                    'nome' => 'Banca Valida',
                    'categoria' => 'banca',
                    'bairro' => 'Polana',
                    'latitude' => -25.9620,
                    'longitude' => 32.5890,
                ],
                [
                    'nome' => '',
                    'categoria' => 'mercearia',
                    'bairro' => 'Baixa',
                    'latitude' => -25.9692,
                    'longitude' => 32.5732,
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('importados', 1)
            ->assertJsonPath('rejeitados.0.linha', 2)
            ->assertJsonPath('rejeitados.0.motivo', 'O nome é obrigatório.');

        $this->assertDatabaseHas('pontos_venda', ['nome' => 'Banca Valida']);
        $this->assertDatabaseCount('pontos_venda', 1);
    }

    public function test_rejeita_duplicado_pelo_nome_e_proximidade(): void
    {
        PontoVenda::create([
            'nome' => 'Mercearia Central',
            'categoria' => 'mercearia',
            'bairro' => 'Baixa',
            'latitude' => -25.9692,
            'longitude' => 32.5732,
            'origem' => 'manual',
        ]);

        $response = $this->postJson('/api/pontos/importar', [
            'pontos' => [
                [
                    'nome' => '  mercearia   central ',
                    'categoria' => 'mercearia',
                    'bairro' => 'Baixa',
                    'latitude' => -25.96925,
                    'longitude' => 32.57325,
                ],
                [
                    'nome' => 'Quiosque Novo',
                    'categoria' => 'outro',
                    'bairro' => 'Baixa',
                    'latitude' => -25.9680,
                    'longitude' => 32.5740,
                ],
                [
                    'nome' => 'Quiosque Novo',
                    'categoria' => 'outro',
                    'bairro' => 'Baixa',
                    'latitude' => -25.96801,
                    'longitude' => 32.57401,
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('importados', 1)
            ->assertJsonCount(2, 'rejeitados');

        $this->assertSame(
            'Já existe um ponto com o mesmo nome a menos de 30 m.',
            $response->json('rejeitados.0.motivo')
        );
        $this->assertDatabaseCount('pontos_venda', 2);
    }
}
