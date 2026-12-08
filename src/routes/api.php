<?php


use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\StatusController;
use App\Http\Controllers\Api\V1\CadastroController;
use App\Http\Controllers\Api\V1\ServicoController;
use App\Http\Controllers\Api\V1\CategoriaController;
use App\Http\Controllers\Api\V1\FavoritosController;
use App\Http\Controllers\Api\V1\AgendamentoController;
use App\Http\Controllers\Api\V1\DepoimentoController;
use KitLoong\MigrationsGenerator\Schema\Models\Index;


Route::prefix('v1')->group(function(){

    // Status da API - Verifica se a API está respondendo
    Route::get('/status', [StatusController::class, 'index']);
    
    //Cadastros 
    Route::post('/cadastro', [CadastroController::class, 'store']);
    

    //Categoria
    Route::get('/categorias', [CategoriaController::class, 'index']);
    

    // SERVIÇO
    Route::get('/servicos', [ServicoController::class, 'index']);
    Route::get('/servicos/{id}', [ServicoController::class, 'show']);
    Route::get('/servicos/{id}/depoimentos', [ServicoController::class, 'depoimentos']);
  

    //Favoritos
    Route::get('/favoritos', [FavoritosController::class, 'index']);
    Route::post('/favoritos/{id}/servico', [FavoritosController::class, 'store']);
    Route::patch('/favoritos/{id}/servico', [FavoritosController::class, 'desfavoritar']);

    //Agendamentos
    Route::get('/servicos/{id}/horarios', [AgendamentoController::class, 'horariosLivres']);
    // ex: GET /api/v1/servicos/3/horarios?data=2026-12-30 
    // (o "?data" serve para específicar uma data)
    
    //Rota que faz um novo agendamento
    Route::post('/agendamentos', [AgendamentoController::class, 'store']);//<-- colocar id do login aqui

    //<-- colocar id do login aqui
    
    //Rota que pega todos os agendamento de um cliente específico 
    Route::get('/agendamentos/{id}', [AgendamentoController::class, 'agendamentos'])->whereNumber('id');
    
    //Rota que mostra os detalhes de um serviço no agendamento
    Route::get('/agendamentos/{id}/detalhe', [AgendamentoController::class, 'detalhesAgendamento']);
    
    //Rota que cancela um agendamento PENDENTE ou CONFIRMADO
    Route::patch('/agendamentos/{id}/cancelar', [AgendamentoController::class, 'cancelar']);
    
    //Rota que verifica se existe um depoimento pendete após o agendamento for CONCLUIDO
    Route::get('/agendamentos/{id}/depoimentos-pendetes', [AgendamentoController::class, 'pendentesDepoimento']);

    //Rota que conta quantas vezes o cliente dispensam o depoimento de um agendamento CONCLUIDO 
    Route::patch('/agendamentos/{id}/depoimentos/dispensar', [AgendamentoController::class, 'dispensarDepoimento'])->whereNumber('id');

    //Rota que cria um depoimento pós agendamento CONCLUIDO
    Route::post('/agendamentos/{id}/depoimentos', [DepoimentoController::class, 'store'])->whereNumber('id');


    //Perfil //<-- colocar id do login aqui
    Route::get('/perfil/{id}', [CadastroController::class, 'consulta']); 



}); 
