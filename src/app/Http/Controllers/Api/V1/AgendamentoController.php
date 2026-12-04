<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use App\Models\Servico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\Agendamento;
use App\Models\Cliente;

class AgendamentoController extends Controller{

    // API (GET) que busca todos os agendamentos de um cliente
    public function agendamentos(int $id): JsonResponse
    {   
        // 2. Busca o cliente pelo id da rota. Se não existir, responde 404.
        $cliente = Cliente::findOrFail($id);

        $agendamentos = $cliente->agendamentos()
            ->orderByDesc('data_agendamento')
            ->get();

        return response()->json([
            'success'   => true,
            'message'   => 'agendamentos consultados com sucesso',
            'total'     => $agendamentos->count(),
            'data'      => $agendamentos,
        ]);
    }

    public function detalhesAgendamento(int $id): JsonResponse{
        
        $detalhesAgendamento = Agendamento::findOrFail($id);

        $detalhes = $detalhesAgendamento->detalhes()
            ->with('Servico:nome_servico, imagem_servico', 'data_agendamento', 'status_agendamtno')
            ->orderByDesc('data_agendamento')
            ->get();

        return response()->json([
            'success'   => true,
            'message'   => 'serviço agendado consultado com sucesso',
            'data'      => $detalhesAgendamento,
        ]);
    }
    
    // API (GET) que busca todos os horários livres de um serviço 
    public function horariosLivres(Request $request, int $id): JsonResponse{
        
        // 1. Valida a data recebida na URL (?data=2026-12-15): obrigatória, no formato
        // AAAA-MM-DD e não pode ser anterior a hoje. Se falhar, o Laravel responde
        // 422 e o resto do método não roda.
    
        $dados = $request->validate([
            'data' => 'required|date_format:Y-m-d|after_or_equal:today',
        ]);

        

        // 2. Busca o serviço pelo id da rota. Se não existir, responde 404.
        $servico = Servico::findOrFail($id);
        
        // 3. Guarda os ids dos horários que já têm agendamento nesse dia, para esse serviço.
        $ocupados = Agendamento::where('id_servico', $servico->id_servico)
            ->where('data_agendamento', $dados['data'], 'status_agendamento' != 'CANCELADO')
            ->pluck('id_horario');

        // 4. Busca os horários cujo id NÃO está na lista de ocupados, em ordem de início. 
        $livres = Horario::whereNotIn('id_horario', $ocupados)
            ->orderBy('inicio_horario')
            ->get();

        return response()->json([
            'success'   => true,
            'total'     => $livres->count(),
            'data'      => $livres,
        ]);
    
    }

    // API (POST) que faz um agendamentos
    public function store(Request $request): JsonResponse
    {

        // 1. Verifica se aqueles serviço, horário e data existem
        $dados = $request->validate([
            'id_cliente'        => 'required|integer',
            'id_servico'        => 'required|integer',
            'id_horario'        => 'required|integer',
            'id_especialista'   => 'required|integer',
            'id_sala'           => 'required|integer',
            'data_agendamento'  => 'required|date_format:Y-m-d|after_or_equal:today'
        ]);

        Servico::findOrFail($dados['id_servico']);
        Horario::findOrFail($dados['id_horario']);
        
        // 2. Tenta criar o agendamentos solicitado caso 
        //    dê 23000, ele retorna a messagem dizendo
        //    que aquele horário acabou de ser ocupado.

        try {
            $agendamentos = Agendamento::create([
                'id_cliente'            => $dados['id_cliente'], // do login (token), nunca do corpo do 
                'id_servico'            => $dados['id_servico'],
                'id_horario'            => $dados['id_horario'],
                'id_especialista'       => $dados['id_especialista'],
                'id_sala'               => $dados['id_sala'],
                'data_agendamento'      => $dados['data_agendamento'],
                'status_agendamento'    =>'PENDENTE',
            
            ]);
        } catch (QueryException $e) {
            // 23000 = violou o UNIQUE: alguém pegou o horário antes
            if ($e->getCode() === '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'este horário acabou de ser ocupado, escolha outro',
                ], 409);
            }
            throw $e;
        }
        
        return response()->json([
            'success' => true,
            'data' => $agendamentos,
        ], 201);
    }

}
