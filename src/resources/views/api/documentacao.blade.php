<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API VivaBemSpa</title>

    {{-- Mesmos estilos do dashboard (AdminLTE + identidade da Casa do Barista) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('admin/css/adminlte.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/estilo-admin.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/documentacao.css') }}">

   
</head>

<body>

    {{-- TOPO --}}
    <header class="api-topo">
        <div class="container text-center">
            <img src="{{ asset('vivabem-spa/assets/logo.png') }}" alt="Casa do Barista">
        </div>
    </header>

    <main class="py-4">
        <div class="container">

            {{-- TITULO --}}
            <div class="row mb-3">
                <div class="col-sm-8">
                    <h1 class="mb-0 fs-3">Documentação da API</h1>
                    <p class="mb-0">Viva Bem Spa - API REST v1</p>
                </div>
                <div class="col-sm-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Site</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Documentação da API</li>
                        </ol>
                    </nav>
                </div>
            </div>

            {{-- INFORMAÇÕES --}}
            <div class="aviso-api mb-4">
                <p class="mb-2">
                    Documentação dos endpoints para integração com o aplicativo do cliente. O aplicativo atende
                    clientes sentados em uma mesa, identificada exclusivamente por um QR Code. Diferentes clientes
                    autenticados podem participar do mesmo atendimento; cada item registra quem o solicitou. O
                    pagamento é presencial e o encerramento é confirmado pela equipe.
                </p>
                <p class="mb-2">
                    <strong>URL base:</strong> <code>{{ url('/api/v1') }}</code>
                </p>
                <p class="mb-0">
                    <span class="badge badge-implementado">Implementado</span> endpoint disponível.
                    <span class="badge badge-previsto">Previsto</span> endpoint planejado; a resposta indicada é a
                    sugerida.
                </p>
            </div>

            @php
                // Formato padrão: success (bool), message (string) e data (objeto/lista).
                // Último item = true quando o endpoint já existe em routes/api.php
                $secoes = [
                    '1. Sistema' => [
                        ['GET', '/status', 'Monitorar saúde da API', '200: { success, data: { aplicacao, api, status } }', true],
                    ],
                    '2. Conta e autenticação do cliente' => [
                        ['POST', '/cadastro', 'Criar conta; e-mail único; senha hash.', '201: { success, message, data: { cliente, token } } | 409 e-mail já cadastrado | 422 validação', true],
                        ['POST', '/auth/login', 'Autenticar e emitir token', '200: { success, data: { cliente, token } } | 401 credenciais inválidas', false],
                        ['POST', '/auth/logout', 'Revogar token atual', '200: { success, message }', false],
                        ['GET', '/auth/me', 'Obter identidade autenticada', '200: { success, data: { cliente } }', false],
                        ['POST', '/auth/esqueci-senha', 'Solicitar recuperação de acesso', '200: { success, message } (sempre genérica)', false],
                        ['POST', '/auth/redefinir-senha', 'Validar token e atualizar senha', '200: { success, message } | 422 token inválido', false],
                    ],
                    '3. Home e Serviços' => [
                        ['GET', '/categorias', 'Listar categorias ativas', '200: { success, total, data: [categorias] }', true],
                        ['GET', '/banner(galeria)', 'Buscar banners, destaques ativos', '200: { success, message, total, data: [banner] }', false],
                        ['GET', '/servicos', 'Listar serviços ativos em ordem alfabética (rota atual; no catálogo: /servico, com busca, categoria e destaque)', '200: { success, message, total, data: [servicos] }', true],
                        ['GET', '/servicos/{id}', 'Detalhes de produto disponível', '200: { success, message, data: servicoAtual } | 404 produto não encontrado', true],
                        ['GET', '/servicos/{id}}/depoimentos', 'Busca os depoimentos, do mais novo ao mais velho, de um serviço específico, se houver', '200: { success, message, total, data: [depoimentos] } | 404 Depoimentos não encontrado', true],
                        ['GET', '/servicos/{id}/horarios', 'Ver todos os horários disponíveis para tratamento em um dia específico', '200: { success, data: [horarios] } |404 o serviço não foi encontrado | 422 data anterior à hoje', true],
                    ],

                    '4. Perfil e notificações (requer login)' => [
                        ['GET', '/perfil/{id}', 'Consultar dados cadastrais', '200: { success, data: cliente }', true],
                        ['PATCH', '/perfil', 'Atualizar nome, telefone e foto autorizados', '200: { success, data: cliente } | 422', false],
                        ['GET', '/notificacoes', 'Buscar as notifcacoes do usuário', '200: { success, data: [notificacoes] } | 404 ', false],
                        ['GET', '/favoritos', 'Buscar todos os favoritos do usuário', '200: { success, data: [favoritos] }', true],
                        ['POST', '/favoritos/{id}/servico', 'Favoritar um serviço do spa', '201: { success, data: favoritos } | 404 | 409 já favoritado', true],
                        ['PATCH', '/favoritos/{id}/servico', 'Remover um serviço de favoritos', '200: { success, message } | 404 sem favoritos', true],

                    ],

                    '5. Agendamentos (requer login)' => [
                        ['GET', '/agendamentos/{id}', 'Listar todos os agendamentos do cliente', '200: { success, total, data: [agendamentos] }', true],
                        ['GET', '/agendamentos/{id}/detalhe', 'Consultar serviço, valor, data e status', '200: { success, data: { servico, descricao, data, status } }', true],
                        ['POST', '/agendamentos', 'Criar um novo agendamento', '201: { success, data: { agendamento } } | 422 horário não encontrado| 409 horário indisponível', true],
                        ['PATCH', '/agendamentos/{id}/cancelar', 'Solicitar o cancelamento de um agendamento', '200: { success, data: agendamento } 404 agendamento não encontrado| 409 não foi possível encontrar o agendamento', true],
                        ['POST', '/agendamentos/{id}/depoimentos', 'Registrar uma nova avaliação após a conclusão do agendamento', '201: { success, data: avaliacoes } | 422 | 409 já avaliado', true],
                    
                    ],
                ];
                $cores = ['GET' => 'success', 'POST' => 'warning', 'PATCH' => 'danger', 'PUT' => 'danger', 'DELETE' => 'danger']
            @endphp

            {{-- ENDPOINTS --}}
            @foreach ($secoes as $titulo => $endpoints)
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">{{ $titulo }}</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle m-0">
                                <thead>
                                    <tr>
                                        <th>Método</th>
                                        <th>Rota (relativa a /api/v1)</th>
                                        <th>Finalidade</th>
                                        <th>Situação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($endpoints as [$metodo, $rota, $finalidade, $resposta, $ok])
                                        <tr>
                                            <td>
                                                <span class="badge metodo text-bg-{{ $cores[$metodo] ?? 'success' }}">{{ $metodo }}</span>
                                            </td>
                                            <td><code>{{ $rota }}</code></td>
                                            <td>{{ $finalidade }}</td>
                                            <td>
                                                <button type="button"
                                                    class="badge border-0 {{ $ok ? 'badge-implementado' : 'badge-previsto' }}"
                                                    data-bs-toggle="modal" data-bs-target="#modal-resposta"
                                                    data-metodo="{{ $metodo }}"
                                                    data-url="{{ url('/api/v1' . $rota) }}"
                                                    data-rota="{{ $rota }}"
                                                    data-resposta="{{ $resposta }}"
                                                    data-implementado="{{ $ok ? '1' : '0' }}"
                                                    title="Ver resposta">
                                                    <i class="bi {{ $ok ? 'bi-play-fill' : 'bi-eye' }}"></i>
                                                    {{ $ok ? 'Implementado' : 'Previsto' }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <small>{{ count($endpoints) }} endpoint(s)</small>
                    </div>
                </div>
            @endforeach

        </div>
    </main>

    <footer class="app-footer">
        <div class="container">
            <strong>
                Criado e desenvolvido por TIPI06 - &copy; 2026&nbsp;
                <a href="https://casadobarista.com.br" class="text-decoration-none">CASA DO BARISTA</a>.
            </strong>
            Todos os direitos reservados.
        </div>
    </footer>

    {{-- MODAL: RESPOSTA DINÂMICA DO ENDPOINT --}}
    <div class="modal fade" id="modal-resposta" tabindex="-1" aria-labelledby="modal-resposta-titulo"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-resposta-titulo">Resposta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1"><strong>Resposta documentada</strong>
                        <span class="badge badge-previsto" id="resp-situacao"></span>
                    </p>
                    <pre class="exemplo mb-3"><code id="resp-doc"></code></pre>

                    <div id="resp-dinamica">
                        <p class="mb-2"><strong>Resposta em tempo real</strong>
                            <span class="badge text-bg-success" id="resp-status">-</span>
                            <code id="resp-url"></code>
                            <small class="ms-2" id="resp-tempo"></small>
                        </p>
                        <pre class="exemplo" id="resp-corpo">Carregando...</pre>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="resp-recarregar">
                        <i class="bi bi-arrow-clockwise"></i> Executar novamente
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous">
    </script>
    <script>
        const modalResposta = document.getElementById('modal-resposta');
        const respTitulo = document.getElementById('modal-resposta-titulo');
        const respStatus = document.getElementById('resp-status');
        const respUrl = document.getElementById('resp-url');
        const respTempo = document.getElementById('resp-tempo');
        const respCorpo = document.getElementById('resp-corpo');
        let requisicao = {};

        // Chama o endpoint de verdade e mostra o retorno
        async function executar() {
            respStatus.textContent = '...';
            respStatus.className = 'badge text-bg-warning';
            respTempo.textContent = '';
            respCorpo.textContent = 'Carregando...';

            const inicio = performance.now();

            try {
                const resposta = await fetch(requisicao.url, {
                    method: requisicao.metodo,
                    headers: { 'Accept': 'application/json' }
                });
                const texto = await resposta.text();

                let corpo = texto;
                try {
                    corpo = JSON.stringify(JSON.parse(texto), null, 4);
                } catch (e) {}

                respStatus.textContent = resposta.status + ' ' + resposta.statusText;
                respStatus.className = 'badge ' + (resposta.ok ? 'text-bg-success' : 'text-bg-danger');
                respCorpo.textContent = corpo;
            } catch (erro) {
                respStatus.textContent = 'Erro';
                respStatus.className = 'badge text-bg-danger';
                respCorpo.textContent = 'Não foi possível chamar o endpoint: ' + erro.message;
            }

            respTempo.textContent = Math.round(performance.now() - inicio) + ' ms';
        }

        modalResposta.addEventListener('show.bs.modal', function(event) {
            const botao = event.relatedTarget;

            const implementado = botao.getAttribute('data-implementado') === '1';

            requisicao = {
                metodo: botao.getAttribute('data-metodo'),
                url: botao.getAttribute('data-url')
            };

            respTitulo.textContent = requisicao.metodo + ' /api/v1' + botao.getAttribute('data-rota');
            respUrl.textContent = requisicao.url;
            document.getElementById('resp-doc').textContent = botao.getAttribute('data-resposta');

            const situacao = document.getElementById('resp-situacao');
            situacao.textContent = implementado ? 'Implementado' : 'Previsto';
            situacao.className = 'badge ' + (implementado ? 'badge-implementado' : 'badge-previsto');

            // Resposta em tempo real só existe para endpoints implementados
            document.getElementById('resp-dinamica').hidden = !implementado;
            document.getElementById('resp-recarregar').hidden = !implementado;

            if (implementado) {
                executar();
            }
        });

        document.getElementById('resp-recarregar').addEventListener('click', executar);
    </script>

</body>

</html>