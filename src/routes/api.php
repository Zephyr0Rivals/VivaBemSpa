<?php


use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\StatusController;
use App\Http\Controllers\Api\V1\CadastroController;
use App\Http\Controllers\Api\V1\ServicoController;
use App\Http\Controllers\Api\V1\CategoriaController;
use App\Http\Controllers\Api\V1\FavoritosController;
use App\Http\Controllers\Api\V1\AgendamentoController;
use App\Http\Controllers\Api\V1\PerfilController;
use App\Http\Controllers\Api\V1\DepoimentoController;
use App\Http\Controllers\Api\V1\AuthController;


Route::prefix('v1')->group(function(){

    /* ------------------------------- SISTEMA ------------------------------- */

        /* Status da API - Verifica se a API está respondendo */
        Route::get('/status', [StatusController::class, 'index']);
    
    /* ------------------- CONTAS E AUTENTICAÇÃO DO CLIENTE ------------------ */    
        
        /*CADASTRO */
        Route::post('/cadastro', [CadastroController::class, 'store']);


    /* ----------------------------- HOME E SERVIÇOS --------------------- */

        /*CATEGORIA*/ 
            Route::get('/categorias', [CategoriaController::class, 'index']);
        

        /* SERVIÇO*/
            Route::get('/servicos', [ServicoController::class, 'index']);
            Route::get('/servicos/{id}', [ServicoController::class, 'show']);
            Route::get('/servicos/{id}/depoimentos', [ServicoController::class, 'depoimentos']);
            Route::get('/servicos/{id}/horarios', [AgendamentoController::class, 'horariosLivres']);
            // ex: GET /api/v1/servicos/3/horarios?data=2026-12-30 
            // (o "?data" serve para específicar uma data)

  
    /* AGENDAMENTOS  */
        
        //Rota que verifica se existe depoimentos pendetes em agendamentos CONCLUIDOS
        Route::get('/agendamentos/{id}/depoimentos-pendetes', [AgendamentoController::class, 'pendentesDepoimento']);


    /* -------------------------------------------------------------------------- */
    /*                            ROTA PARA FAZER LOGIN                           */
    
    /* -------------------------------------------------------------------------- */
        Route::get('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    /* -------------------------------------------------------------------------- */
    /*                          Requer token Sanctum válido                       */
    /* -------------------------------------------------------------------------- */
    Route::middleware('auth:sanctum')->group(function (){

        /*CONTAS E AUTENTICAÇÃO DO CLIENTE*/

            Route::get('/auth/me', [AuthController::class, 'me']);
            Route::post('/auth/logout', [AuthController::class, 'logout']);
            Route::get('/perfil', [PerfilController::class, 'show']);
            Route::patch('/perfil', [PerfilController::class, 'update']);
        
        
        /*PERFIL E NOTIFICAÇÕES(LOGIN)*/
        
            //Perfil 
            Route::get('/perfil/{id}', [CadastroController::class, 'consulta']); 
        
            //Favoritos
            Route::get('/favoritos', [FavoritosController::class, 'index']);
            Route::post('/favoritos/{id}/servico', [FavoritosController::class, 'store']);
            Route::patch('/favoritos/{id}/servico', [FavoritosController::class, 'desfavoritar']);
        
        
        /* AGENDAMENTOS(LOGIN)*/
        
            //Rota que pega todos os agendamento de um cliente específico 
            Route::get('/agendamentos/{id}', [AgendamentoController::class, 'agendamentos'])->whereNumber('id');
        
            //Rota que mostra os detalhes de um serviço no agendamento
            Route::get('/agendamentos/{id}/detalhe', [AgendamentoController::class, 'detalhesAgendamento']);

            //Rota que faz um novo agendamento
            Route::post('/agendamentos', [AgendamentoController::class, 'store']);//<-- colocar id do login aqui

            //Rota que cancela um agendamento PENDENTE ou CONFIRMADO
            Route::patch('/agendamentos/{id}/cancelar', [AgendamentoController::class, 'cancelar']);

            //Rota que cria um depoimento pós agendamento CONCLUIDO
            Route::post('/agendamentos/{id}/depoimentos', [DepoimentoController::class, 'store'])->whereNumber('id');
        
            //Rota que conta quantas vezes o cliente dispensam o depoimento de um agendamento CONCLUIDO 
            Route::patch('/agendamentos/{id}/depoimentos/dispensar', [AgendamentoController::class, 'dispensarDepoimento'])->whereNumber('id');
            
        
    });


}); 
