<?php

namespace App\Http\Controllers\Api\V1;
use App\Models\Agendamento;
use App\Models\Depoimento;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class DepoimentoController extends Controller{

    public function store(Request $request, int $id): JsonResponse{
    
        $dados = $request->validate([
            'nota'      => 'required|integer|between:1,5',
            'titulo'    => 'required|string|max:50',
            'descricao' => 'nullable|string|max:500',
        ]);

        // as 3 conferências: é meu? foi concluído? existe?
        $agendamento = Agendamento::where('id_agendamento', $id)
            ->where('id_cliente', $request->user()->id_cliente)//<-- colocar id do login aqui
            ->where('status_agendamento', 'CONCLUIDO')
            ->firstOrFail();

        try {
            $depoimento = Depoimento::create([
                'id_agendamento'    => $agendamento->id_agendamento,
                'id_cliente'        => $agendamento->id_cliente,   // vem do agendamento, não do app
                'id_servico'        => $agendamento->id_servico,
                'titulo_depoimento' => $dados['titulo'],
                'nota_depoimento'   => $dados['nota'],
                'descricao_depoimento'  => $dados['descricao'] ?? null,
                'status_depoimento' => 'PENDENTE',
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'você já avaliou este atendimento',
                ], 409);
            }
            throw $e;
        }

        return response()->json(['success' => true, 'data' => $depoimento], 201);
    }


}