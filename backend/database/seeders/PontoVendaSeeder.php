<?php

namespace Database\Seeders;

use App\Models\PontoVenda;
use Illuminate\Database\Seeder;

class PontoVendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pontos = [
            ['nome' => 'Mercearia da Baixa', 'categoria' => 'mercearia', 'bairro' => 'Baixa', 'contacto' => '840000001', 'latitude' => -25.9692, 'longitude' => 32.5732],
            ['nome' => 'Banca Central', 'categoria' => 'banca', 'bairro' => 'Baixa', 'contacto' => '840000002', 'latitude' => -25.9675, 'longitude' => 32.5710],
            ['nome' => 'Ambulante da Baixa', 'categoria' => 'ambulante', 'bairro' => 'Baixa', 'contacto' => null, 'latitude' => -25.9710, 'longitude' => 32.5755],
            ['nome' => 'Banca da Polana', 'categoria' => 'banca', 'bairro' => 'Polana', 'contacto' => '840000004', 'latitude' => -25.9620, 'longitude' => 32.5890],
            ['nome' => 'Mercearia Alto Maé', 'categoria' => 'mercearia', 'bairro' => 'Alto Maé', 'contacto' => '840000005', 'latitude' => -25.9580, 'longitude' => 32.5640],
            ['nome' => 'Quiosque Sommerschield', 'categoria' => 'outro', 'bairro' => 'Sommerschield', 'contacto' => '840000006', 'latitude' => -25.9560, 'longitude' => 32.5980],
            ['nome' => 'Banca Xipamanine', 'categoria' => 'banca', 'bairro' => 'Xipamanine', 'contacto' => null, 'latitude' => -25.9440, 'longitude' => 32.5560],
            ['nome' => 'Mercearia Malhangalene', 'categoria' => 'mercearia', 'bairro' => 'Malhangalene', 'contacto' => '840000008', 'latitude' => -25.9530, 'longitude' => 32.5840],
            ['nome' => 'Ambulante Maxaquene', 'categoria' => 'ambulante', 'bairro' => 'Maxaquene', 'contacto' => null, 'latitude' => -25.9380, 'longitude' => 32.5790],
            ['nome' => 'Mercearia Coop', 'categoria' => 'mercearia', 'bairro' => 'Coop', 'contacto' => '840000010', 'latitude' => -25.9485, 'longitude' => 32.5720],
            ['nome' => 'Banca Hulene', 'categoria' => 'banca', 'bairro' => 'Hulene', 'contacto' => '840000011', 'latitude' => -25.9120, 'longitude' => 32.5860],
            ['nome' => 'Ambulante Costa do Sol', 'categoria' => 'ambulante', 'bairro' => 'Costa do Sol', 'contacto' => null, 'latitude' => -25.9180, 'longitude' => 32.6320],
        ];

        foreach ($pontos as $ponto) {
            PontoVenda::create([
                ...$ponto,
                'origem' => 'manual',
            ]);
        }
    }
}
