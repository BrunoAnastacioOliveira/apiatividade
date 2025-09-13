<?php

namespace App\Http\Controllers;

use App\Models\Estoque;
use Illuminate\Http\Request;

class EstoqueController extends Controller
{
    // Listar todos os registros
    public function index()
    {
        return response()->json(Estoque::all(), 200);
    }

    // Criar novo registro
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomeprod'      => 'required|string|max:255',
            'marcaprod'     => 'required|string|max:255',
            'descprod'      => 'nullable|string',
            'qtdprod'       => 'required|integer',
            'dtentradaprod' => 'required|date',
            'dtsaidaprod'   => 'nullable|date',
        ]);

        $estoque = Estoque::create($validated);

        return response()->json($estoque, 201);
    }

    // Mostrar um registro específico
    public function show(Estoque $estoque)
    {
        return response()->json($estoque, 200);
    }

    // Atualizar um registro existente
    public function update(Request $request, Estoque $estoque)
    {
        $validated = $request->validate([
            'nomeprod'      => 'sometimes|required|string|max:255',
            'marcaprod'     => 'sometimes|required|string|max:255',
            'descprod'      => 'nullable|string',
            'qtdprod'       => 'sometimes|required|integer',
            'dtentradaprod' => 'sometimes|required|date',
            'dtsaidaprod'   => 'nullable|date',
        ]);

        $estoque->update($validated);

        return response()->json($estoque, 200);
    }

    // Deletar um registro
    public function destroy(Estoque $estoque)
    {
        $estoque->delete();
        return response()->json(null, 204);
    }
}
