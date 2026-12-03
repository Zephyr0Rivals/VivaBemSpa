<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Servico;
use App\Models\Galeria;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(): View
    {
        $listaGaleria = Galeria::where('status_galeria', 'ATIVO')->get();

        // Vai buscar os serviços ativos para mandar para o carrossel da Home
        $listaServico = Servico::where('status_servico', 'ATIVO')->get();

        // Busca os depoimentos aprovados
     
        $depoimentos = collect();
        // Busca os eventos ativos (nomeado exatamente como $eventos)
        $eventos = DB::connection('mysql')->table('tbl_evento')
            ->leftJoin('tbl_categoria', 'tbl_evento.id_categoria', '=', 'tbl_categoria.id_categoria')
            ->where('tbl_evento.status_evento', 'ATIVO')
            ->select('tbl_evento.*', 'tbl_categoria.nome_categoria')
            ->orderBy('tbl_evento.data_evento')
            ->orderBy('tbl_evento.horario_evento')
            ->get();

        // Retorna a view no FINAL com todas as variáveis necessárias
        return view('site.home.home', compact('listaServico', 'listaGaleria', 'depoimentos',  'eventos'));
    }
}
