<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use App\Models\Servico;
use App\Models\Depoimento;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\Agendamento;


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
    
    // API que expande os dados do serviço agendado pelo cliente //<-- colocar id do login aqui
    public function detalhesAgendamento(int $id): JsonResponse{
        
        $agendamento = Agendamento::
            with('detalhes:id_servico,nome_servico,imagem_servico,descricao_servico')
            ->findOrFail($id);

        
        return response()->json([
            'success'   => true,
            'message'   => 'detalhes do agendamento consultado com sucesso',
            'data'      => [
                'data_agendamento'      => $agendamento->data_agendamento,
                'status_agendamento'    => $agendamento->status_agendamento,
                'servico'               => $agendamento->detalhes,
            ],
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
                'id_cliente'            => $dados['id_cliente'], //<-- colocar id do login aqui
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
    // API que cancela um agendamento PENDENTE ou CONFIRMADO //<-- colocar id do login aqui
    public function cancelar(int $id): JsonResponse{

        $cancelamento = Agendamento::where('id_agendamento', $id)
            ->whereIn('status_agendamento', ['PENDENTE', 'CONFIRMADO'])
            ->firstOrFail();
        
        $cancelamento->update(['status_agendamento'  => 'CANCELADO']);

        return response()->json([
            'success'   => true,
            'message'   => 'agendamento cancelado com sucesso',
            'data'      => $cancelamento,
        ], 200);
    }
    // API que verifica se há depoimentos pendentes em agendamentos CONCLUÍDOS
    public function pendentesDepoimento(int $id): JsonResponse{  //<-- colocar id do login aqui
        
        $pendentes = Agendamento::where('id_cliente', $id)
            ->where('status_agendamento', 'CONCLUIDO')
            ->doesntHave('depoimentos')
            ->where('qtd_dispensas_avaliacao_agendamento', '<', 3)  // depois de 3 "depois", para de perguntar se o cliente quer agendar
            ->where(function ($q) {  // ← os parênteses importam
                $q->whereNull('lembrar_avaliacao_agendamento')
                    ->orWhere('lembrar_avaliacao_agendamento', '<=', now());
            })
            ->with('servico:id_servico,nome_servico')
            ->get();

        return response()->json([
            'success'   => true,
            'total'     => $pendentes->count(),
            'data'      => $pendentes,
        ]);
    }
    // API que conta quantas vezes o cliente dispensam o depoimento de um agendamento CONCLUIDO
    // Caso passe de 3 ele para de mandar lembrentes na notificação
    public function dispensarDepoimento(int $id): JsonResponse{
        
        $agendamento = Agendamento::where('id_agendamento', $id)
            ->where('id_cliente') //<-- colocar id do login aqui
            ->where('status_agendamento', 'CONCLUIDO')
            ->doesntHave('depoimentos')
            ->firstOrFail();

        $agendamento->update([
            'lembrar_avaliacao_agendamento'         => now()->addDays(3),
            'qtd_dispensas_avaliacao_agendamento'   => $agendamento->qtd_dispensas_avaliacao_agendamento + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'tudo bem, perguntaremos novamente mais tarde',
        ]);
}

}
