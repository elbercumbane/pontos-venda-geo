<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportarPontosRequest;
use App\Http\Requests\StorePontoVendaRequest;
use App\Http\Requests\UpdatePontoVendaRequest;
use App\Models\PontoVenda;
use App\Services\GeoService;
use App\Services\ImportacaoPontosService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PontoVendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $pontos = PontoVenda::query()
            ->when(
                $request->filled('categoria'),
                fn ($query) => $query->where('categoria', $request->string('categoria'))
            )
            ->orderBy('id')
            ->get();

        return response()->json($pontos);
    }

    /**
     * Display points within a radius of the given coordinates.
     */
    public function proximos(Request $request, GeoService $geo): JsonResponse
    {
        $dados = $request->validate([
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'raio_km' => ['required', 'numeric', 'between:0.1,50'],
        ]);

        $lat = (float) $dados['lat'];
        $lng = (float) $dados['lng'];
        $raioKm = (float) $dados['raio_km'];
        $box = $geo->boundingBox($lat, $lng, $raioKm);

        $pontos = PontoVenda::query()
            ->whereBetween('latitude', [$box['min_lat'], $box['max_lat']])
            ->whereBetween('longitude', [$box['min_lng'], $box['max_lng']])
            ->when(
                $request->filled('categoria'),
                fn ($query) => $query->where('categoria', $request->string('categoria'))
            )
            ->get()
            ->map(function (PontoVenda $ponto) use ($geo, $lat, $lng) {
                $ponto->distancia_km = round(
                    $geo->distanciaKm($lat, $lng, $ponto->latitude, $ponto->longitude),
                    3
                );

                return $ponto;
            })
            ->filter(fn (PontoVenda $ponto) => $ponto->distancia_km <= $raioKm)
            ->sortBy('distancia_km')
            ->values();

        return response()->json($pontos);
    }

    /**
     * Count points grouped by neighbourhood.
     */
    public function cobertura(): JsonResponse
    {
        $cobertura = PontoVenda::query()
            ->selectRaw('bairro, count(*) as total')
            ->groupBy('bairro')
            ->orderByDesc('total')
            ->orderBy('bairro')
            ->get()
            ->map(fn (PontoVenda $ponto) => [
                'bairro' => $ponto->bairro,
                'total' => (int) $ponto->total,
            ]);

        return response()->json($cobertura);
    }

    /**
     * Import points from a JSON payload.
     */
    public function importar(ImportarPontosRequest $request, ImportacaoPontosService $importacao): JsonResponse
    {
        return response()->json(
            $importacao->importar($request->validated('pontos'))
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePontoVendaRequest $request): JsonResponse
    {
        $ponto = PontoVenda::create($request->validated());
        $ponto->refresh();

        return response()->json($ponto, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(PontoVenda $ponto): JsonResponse
    {
        return response()->json($ponto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePontoVendaRequest $request, PontoVenda $ponto): JsonResponse
    {
        $ponto->update($request->validated());

        return response()->json($ponto->refresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PontoVenda $ponto): Response
    {
        $ponto->delete();

        return response()->noContent();
    }
}
