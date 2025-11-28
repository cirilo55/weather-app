@extends('layouts.app')

@section('title', 'Dashboard Meteorológico')

@section('content')

<div class="row mb-4">
    <!-- Search Form -->
    <div class="col-md-6">
        <div class="card filter-card">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-search me-2"></i>Buscar por Cidade
                </h5>
                <form method="POST" action="{{ route('weather.fetch.city') }}">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="city" class="form-control"
                               placeholder="Digite o nome da cidade..." required>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<div class="row mb-4">
    <!-- Search and Filter Form -->
    <div class="col-12">
        <form method="GET" action="{{ route('weather.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="city" class="form-label mb-1">Cidade</label>
                <input type="text" name="city" id="city" class="form-control" placeholder="Filtrar por cidade..." value="{{ request('city') }}">
            </div>
            <div class="col-md-3">
                <label for="sort_by" class="form-label mb-1">Ordenar por</label>
                <select name="sort_by" id="sort_by" class="form-select">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Data de Criação</option>
                    <option value="city_name" {{ request('sort_by') == 'city_name' ? 'selected' : '' }}>Cidade</option>
                    <option value="temperature" {{ request('sort_by') == 'temperature' ? 'selected' : '' }}>Temperatura</option>
                    <option value="humidity" {{ request('sort_by') == 'humidity' ? 'selected' : '' }}>Umidade</option>
                    <option value="wind_speed" {{ request('sort_by') == 'wind_speed' ? 'selected' : '' }}>Vento</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="sort_order" class="form-label mb-1">Ordem</label>
                <select name="sort_order" id="sort_order" class="form-select">
                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descendente</option>
                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-1"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

@if($weatherData->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>Dados Meteorológicos
                        <small class="float-end">Total: {{ $weatherData->total() }} registros</small>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="fas fa-city me-1"></i>Cidade</th>
                                    <th><i class="fas fa-flag me-1"></i>País</th>
                                    <th><i class="fas fa-thermometer-half me-1"></i>Temperatura</th>
                                    <th><i class="fas fa-eye me-1"></i>Sensação</th>
                                    <th><i class="fas fa-tint me-1"></i>Umidade</th>
                                    <th><i class="fas fa-compress me-1"></i>Pressão</th>
                                    <th><i class="fas fa-wind me-1"></i>Vento</th>
                                    <th><i class="fas fa-clock me-1"></i>Atualizado</th>
                                    <th><i class="fas fa-cogs me-1"></i>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($weatherData as $data)
                                <tr class="weather-card">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://openweathermap.org/img/w/{{ $data->weather_icon }}.png"
                                                 alt="{{ $data->weather_description }}" class="weather-icon me-2">
                                            <div>
                                                <strong>{{ $data->city_name }}</strong>
                                                <br><small class="text-muted">{{ ucfirst($data->weather_description) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $data->country_code }}</span>
                                    </td>
                                    <td>
                                        <span class="temperature">{{ number_format($data->temperature, 1) }}°C</span>
                                        <br><small class="text-muted">{{ number_format($data->temp_min, 1) }}° / {{ number_format($data->temp_max, 1) }}°</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ number_format($data->feels_like, 1) }}°C</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress me-2" style="height: 20px;">
                                                <div class="progress-bar bg-primary" role="progressbar"
                                                     style="width: {{ $data->humidity }}%"
                                                     aria-valuenow="{{ $data->humidity }}"
                                                     aria-valuemin="0" aria-valuemax="100">
                                                    {{ $data->humidity }}%
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">{{ $data->pressure }} hPa</span>
                                    </td>
                                    <td>
                                        @if($data->wind_speed)
                                            <div>
                                                <i class="fas fa-wind me-1"></i>{{ number_format($data->wind_speed, 1) }} m/s
                                                @if($data->wind_deg)
                                                    <br><small class="text-muted">{{ $data->wind_deg }}°</small>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>
                                            {{ $data->weather_timestamp->format('d/m/Y H:i') }}
                                            <br><span class="text-muted">{{ $data->weather_timestamp->diffForHumans() }}</span>
                                        </small>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('weather.destroy', $data) }}"
                                              onsubmit="return confirm('Tem certeza que deseja excluir este registro?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-center">
                {{ $weatherData->links() }}
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-cloud-rain fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Nenhum dado meteorológico encontrado</h4>
                    <p class="text-muted">Comece buscando dados de uma cidade ou atualize as cidades populares.</p>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Weather Stats Modal (Optional Enhancement) -->
<div class="modal fade" id="statsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Estatísticas Meteorológicas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="card stats-card">
                            <div class="card-body">
                                <h3>{{ $weatherData->count() }}</h3>
                                <p>Cidades Monitoradas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="card stats-card">
                            <div class="card-body">
                                <h3>{{ $weatherData->avg('temperature') ? number_format($weatherData->avg('temperature'), 1) : 0 }}°C</h3>
                                <p>Temperatura Média</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="card stats-card">
                            <div class="card-body">
                                <h3>{{ $weatherData->avg('humidity') ? number_format($weatherData->avg('humidity'), 0) : 0 }}%</h3>
                                <p>Umidade Média</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Geolocation feature (optional enhancement)
    if (navigator.geolocation) {
        const geoBtn = document.createElement('button');
        geoBtn.className = 'btn btn-info btn-sm ms-2';
        geoBtn.innerHTML = '<i class="fas fa-location-dot me-1"></i>Usar Localização';
        geoBtn.onclick = function() {
            navigator.geolocation.getCurrentPosition(function(position) {
                fetch('{{ route("weather.fetch.coordinates") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
            });
        };

        const searchForm = document.querySelector('form[action="{{ route("weather.fetch.city") }}"]');
        if (searchForm) {
            searchForm.appendChild(geoBtn);
        }
    }
});
</script>
@endsection
