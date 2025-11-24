@extends('layouts.app') 

@section('title', 'Dashboard de Resumen Global')

@section('content')
    <div class="container-fluid">
        <h1>📊 Resumen Global del Sistema</h1>
        <p>Métricas clave que representan el estado general de la clínica.</p>
        
        <hr>

        <div class="row g-4">
            
            {{-- KPI 1: Total de Pacientes Registrados --}}
            <div class="col-md-3">
                {{-- $total_patients debe venir del controlador --}}
                <div class="card bg-success text-white p-3 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-user-injured fa-2x float-end"></i>
                        <h5 class="card-title">Pacientes Registrados</h5>
                        <p class="display-4 fw-bold mb-0">{{ $total_patients ?? 0 }}</p>
                        <p class="mb-0">Total de registros activos</p>
                    </div>
                </div>
            </div>

            {{-- KPI 2: Total de Doctores Activos --}}
            <div class="col-md-3">
                {{-- $total_doctors debe venir del controlador --}}
                <div class="card bg-info text-white p-3 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-user-md fa-2x float-end"></i>
                        <h5 class="card-title">Doctores Disponibles</h5>
                        <p class="display-4 fw-bold mb-0">{{ $total_doctors ?? 0 }}</p>
                        <p class="mb-0">Personal médico en el sistema</p>
                    </div>
                </div>
            </div>

            {{-- KPI 3: Total de Citas Registradas (Histórico) --}}
            <div class="col-md-3">
                {{-- $total_appointments debe venir del controlador --}}
                <div class="card bg-primary text-white p-3 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-calendar-alt fa-2x float-end"></i>
                        <h5 class="card-title">Citas Totales</h5>
                        <p class="display-4 fw-bold mb-0">{{ $total_appointments ?? 0 }}</p>
                        <p class="mb-0">Citas registradas (histórico)</p>
                    </div>
                </div>
            </div>

            {{-- KPI 4: Citas Pendientes para Hoy/Próxima Semana --}}
            <div class="col-md-3">
                {{-- $pending_appointments debe venir del controlador --}}
                <div class="card bg-warning text-dark p-3 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-clock fa-2x float-end"></i>
                        <h5 class="card-title">Citas Pendientes</h5>
                        <p class="display-4 fw-bold mb-0">{{ $pending_appointments ?? 0 }}</p>
                        <p class="mb-0">Citas con estado 'pendiente'</p>
                    </div>
                </div>
            </div>
            
        </div>
        
        <hr class="mt-5">

        {{-- Enlaces a Reportes Detallados --}}
        <h2>Más Análisis</h2>
        <div class="d-flex gap-3">
             <a href="{{ route('reports.performance') }}" class="btn btn-outline-success">
                <i class="fas fa-chart-line"></i> Reporte Detallado de Rendimiento
            </a>
            <a href="{{ route('reports.summary') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list"></i> Ver Resumen de Pacientes (Ejemplo de `reports.summary`)
            </a>
        </div>
    </div>
@endsection