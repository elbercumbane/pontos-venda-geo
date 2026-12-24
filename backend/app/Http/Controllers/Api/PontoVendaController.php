<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePontoVendaRequest;
use App\Http\Requests\UpdatePontoVendaRequest;
use App\Models\PontoVenda;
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
