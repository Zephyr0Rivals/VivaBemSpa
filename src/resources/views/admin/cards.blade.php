@include('partials.admin.header')

<section class="dashboard-page" aria-labelledby="dashboard-title">
  <div class="dashboard-welcome mb-4">
    <div>
      <span class="eyebrow">VIVABEM SPA · GESTÃO</span>
      <h1 id="dashboard-title">Visão geral</h1>
      <p>Acompanhe os principais cadastros e a agenda do espaço.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.evento.index') }}"><i class="bi bi-calendar-plus me-2"></i>Gerenciar eventos</a>
  </div>

  <div class="row g-3 g-xl-4 mb-4">
    @php($metricas = [
      ['label' => 'Especialistas', 'valor' => $totalEspecialistas ?? 0, 'icone' => 'bi-person-heart', 'classe' => 'metric-green', 'rota' => 'admin.especialista.index'],
      ['label' => 'Equipamentos', 'valor' => $totalEquipamentos ?? 0, 'icone' => 'bi-tools', 'classe' => 'metric-lime', 'rota' => 'admin.equipamento.index'],
      ['label' => 'Eventos', 'valor' => $totalEventos ?? 0, 'icone' => 'bi-calendar-event', 'classe' => 'metric-gold', 'rota' => 'admin.evento.index'],
      ['label' => 'Imagens da galeria', 'valor' => $totalGaleria ?? 0, 'icone' => 'bi-images', 'classe' => 'metric-sage', 'rota' => 'admin.galeria.index'],
    ])
    @foreach($metricas as $metrica)
      <div class="col-12 col-sm-6 col-xl-3">
        <a class="metric-card {{ $metrica['classe'] }}" href="{{ route($metrica['rota']) }}">
          <span class="metric-icon"><i class="bi {{ $metrica['icone'] }}"></i></span>
          <span class="metric-label">{{ $metrica['label'] }}</span>
          <strong class="metric-value">{{ $metrica['valor'] }}</strong>
          <span class="metric-link">Ver detalhes <i class="bi bi-arrow-up-right"></i></span>
        </a>
      </div>
    @endforeach
  </div>

  <div class="row g-3 g-xl-4 mb-4">
    <div class="col-12 col-xl-8">
      <section class="card dashboard-card h-100">
        <div class="card-header"><div><span class="eyebrow">PLANEJAMENTO</span><h2 class="card-title">Calendário de eventos</h2></div><a href="{{ route('admin.evento.index') }}" class="btn btn-light btn-sm">Abrir agenda <i class="bi bi-arrow-right ms-1"></i></a></div>
        <div class="card-body"><div id="dashboard-calendar" aria-label="Calendário dos eventos"></div></div>
      </section>
    </div>
    <div class="col-12 col-xl-4">
      <section class="card dashboard-card h-100">
        <div class="card-header"><div><span class="eyebrow">AGENDA</span><h2 class="card-title">Próximos eventos</h2></div><span class="agenda-count">{{ $proximosEventos->count() }}</span></div>
        <div class="card-body agenda-list">
          @forelse($proximosEventos as $evento)
            @php($dataEvento = \Illuminate\Support\Carbon::parse($evento['start']))
            <article class="agenda-item">
              <div class="agenda-date"><strong>{{ $dataEvento->format('d') }}</strong><span>{{ mb_strtoupper($dataEvento->locale('pt_BR')->translatedFormat('M')) }}</span></div>
              <div class="agenda-detail"><h3>{{ $evento['title'] }}</h3><p><i class="bi bi-clock me-1"></i>{{ $dataEvento->format('H:i') }} <span class="agenda-dot">·</span> {{ $evento['category'] ?: 'Sem categoria' }}</p></div>
            </article>
          @empty
            <div class="empty-state"><i class="bi bi-calendar2-check"></i><p>Nenhum evento futuro cadastrado.</p><a href="{{ route('admin.evento.index') }}">Adicionar evento</a></div>
          @endforelse
        </div>
      </section>
    </div>
  </div>

  <section class="card dashboard-card dashboard-chart mb-4">
    <div class="card-header"><div><span class="eyebrow">INDICADORES</span><h2 class="card-title">Cadastros do VivaBem</h2></div><span class="text-body-secondary small">Totais atuais</span></div>
    <div class="card-body"><div class="chart-wrap"><canvas id="dashboard-metrics-chart" aria-label="Gráfico dos totais cadastrados" role="img"></canvas></div></div>
  </section>
</section>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const calendarElement = document.getElementById('dashboard-calendar');
  if (calendarElement && window.FullCalendar) {
    const calendar = new FullCalendar.Calendar(calendarElement, {
      locale: 'pt-br', initialView: 'dayGridMonth', initialDate: @json($dataInicial),
      headerToolbar: { start: 'prev,next today', center: 'title', end: 'dayGridMonth,timeGridWeek,listWeek' },
      buttonText: { today: 'Hoje', month: 'Mês', week: 'Semana', list: 'Lista' },
      height: 'auto', nowIndicator: true, dayMaxEvents: true, events: @json($eventos),
      eventClick(info) { window.location.href = @json(route('admin.evento.index')); }
    });
    calendar.render();
  }
  const chartCanvas = document.getElementById('dashboard-metrics-chart');
  if (chartCanvas && window.Chart) {
    new Chart(chartCanvas, {
      type: 'bar',
      data: {
        labels: ['Especialistas', 'Equipamentos', 'Eventos', 'Galeria'],
        datasets: [{
          data: [@json($totalEspecialistas ?? 0), @json($totalEquipamentos ?? 0), @json($totalEventos ?? 0), @json($totalGaleria ?? 0)],
          backgroundColor: ['#556b1f', '#8ba63a', '#d4af37', '#b8c58a'], borderRadius: 10, maxBarThickness: 54
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#edf0e7' } }, x: { grid: { display: false } } } }
    });
  }
});
</script>
