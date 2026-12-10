<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Favoritos;
use Illuminate\Http\Request;

class FavoritosController extends Controller
{
    /* -------------------- API que lista todos os Favoritos -------------------- */
    public function index(Request $request): JsonResponse
    {
        $idCliente = $request->user()->id_cliente;

        // 1- Consultar os favoritos no Banco
        $favoritos = Favoritos::where('status_favoritos', 'ATIVO')
        ->where('id_cliente', $idCliente)
        ->orderBy('id_favoritos', 'asc')
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'favoritos consultadas com sucesso',
            'total' => $favoritos->count(),
            'data' => $favoritos

        ], 200);
        
    }
    /* ----------------------- API que favorita um serviço ---------------------- */
   public function store(Request $request): JsonResponse{
    
        $dados = $request->validate([
            'id_servico' => 'required|integer|exists:tbl_servico,id_servico',
        ]);
        
        $idCliente = $request->user()->id_cliente;

        $favoritos = Favoritos::updateOrCreate(
            ['id_cliente'   => $idCliente, 'id_servico' => $dados['id_servico']],   /* <-- procura este par */
            ['status_favoritos' => 'ATIVO']                                         /* <-- E deixa ele ativo */
        );

        return response()->json([
            'success'   => true,
            'message'   => 'serviço favoritado',
            'data'      => $favoritos,

        ], 201);

    }
    /* --------------------- API que desfavorita um serviço --------------------- */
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