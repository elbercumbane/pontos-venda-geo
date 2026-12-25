<?php

namespace App\Services;

use App\Http\Requests\StorePontoVendaRequest;
use App\Models\PontoVenda;
use Illuminate\Support\Facades\Validator;

class ImportacaoPontosService
{
    public function __construct(private GeoService $geo) {}

    /**
     * @param  array<int, array<string, mixed>>  $linhas
     * @return array{importados: int, rejeitados: array<int, array{linha: int, motivo: string}>}
     */
    public function importar(array $linhas): array
    {
        $regras = (new StorePontoVendaRequest)->rules();
        $mensagens = (new StorePontoVendaRequest)->messages();
        $existentes = PontoVenda::query()->get();
        $aceitesNestePedido = [];
        $rejeitados = [];
        $importados = 0;

        foreach ($linhas as $indice => $linha) {
            $numeroLinha = $indice + 1;
            $validador = Validator::make($linha, $regras, $mensagens);

            if ($validador->fails()) {
                $rejeitados[] = [
                    'linha' => $numeroLinha,
                    'motivo' => $validador->errors()->first(),
                ];

                continue;
            }

            $dados = $validador->validated();
            $dados['origem'] = 'csv';

            if ($this->eDuplicado($dados, $existentes, $aceitesNestePedido)) {
                $rejeitados[] = [
                    'linha' => $numeroLinha,
                    'motivo' => 'Já existe um ponto com o mesmo nome a menos de 30 m.',
                ];

                continue;
            }

            $ponto = PontoVenda::create($dados);
            $existentes->push($ponto);
            $aceitesNestePedido[] = $ponto;
            $importados++;
        }

        return [
            'importados' => $importados,
            'rejeitados' => $rejeitados,
        ];
    }

    /**
     * @param  array<string, mixed>  $dados
     * @param  iterable<int, PontoVenda>  $existentes
     * @param  array<int, PontoVenda>  $aceitesNestePedido
     */
    private function eDuplicado(array $dados, iterable $existentes, array $aceitesNestePedido): bool
    {
        $nome = $this->normalizarNome((string) $dados['nome']);
        $candidatos = [];

        foreach ($existentes as $ponto) {
            $candidatos[] = $ponto;
        }

        foreach ($aceitesNestePedido as $ponto) {
            $candidatos[] = $ponto;
        }

        foreach ($candidatos as $ponto) {
            if ($this->normalizarNome($ponto->nome) !== $nome) {
                continue;
            }

            $distanciaKm = $this->geo->distanciaKm(
                (float) $dados['latitude'],
                (float) $dados['longitude'],
                (float) $ponto->latitude,
                (float) $ponto->longitude
            );

            if ($distanciaKm < 0.03) {
                return true;
            }
        }

        return false;
    }

    private function normalizarNome(string $nome): string
    {
        $nome = preg_replace('/\s+/u', ' ', trim($nome)) ?? trim($nome);

        return mb_strtolower($nome);
    }
}
