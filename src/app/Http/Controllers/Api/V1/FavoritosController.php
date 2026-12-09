<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Favoritos;
use Illuminate\Http\Request;

class FavoritosController extends Controller
{
    // Lista todos os Favoritos
    public function index(): JsonResponse
    {

        // 1- Consultar os favoritos no Banco
        $favoritos = Favoritos::where('status_favoritos', 'ATIVO')
        ->orderBy('id_favoritos', 'asc')
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'favoritos consultadas com sucesso',
            'total' => $favoritos->count(),
            'data' => $favoritos

        ], 200);
        
    }
   public function store(Request $request): JsonResponse{
    
        $dados = $request->validate([
            'id_cliente' => 'required|integer|exists:tbl_cliente,id_cliente',
            'id_servico' => 'required|integer|exists:tbl_servico,id_servico',
        ]);

        $favoritos = Favoritos::firstOrCreate($dados);

        return response()->json([
            'success'   => true,
            'message'   => $favoritos->wasRecentlyCreated
                ? 'serviço favoritado com sucesso!'
                : 'serviço já está nos favoritos!',
            'data'      => $favoritos,

        ], $favoritos->wasRecentlyCreated ? 201 : 200);
   
    }
    public function desfavoritar(Request $request): JsonResponse{
        $dados = $request->validate([
            'id_cliente'    =>  'required|integer|exists:tbl_cliente,id_cliente',
            'id_servico'    =>  'required|integer|exists:tbl_servico,id_servico',
        ]);

        $favoritos = Favoritos::where('id_cliente', $dados['id_cliente'])
            ->where('id_servico', $dados['id_servico'])
            ->where('status_favoritos', 'ATIVO')
            ->firstOrFail();
        

        $favoritos->update(['status_favoritos' => 'INATIVO']);

        return response()->json([
            'success'   => true,
            'message'   => 'serviço desfavoritado com sucesso',
            'data'      => $favoritos,
        ], 200);
    }
}