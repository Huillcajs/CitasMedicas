@extends('layouts.app') 

@section('title', 'Resumen de Pacientes')

@section('content')
    <div class="container-fluid">
        <h1>📑 Resumen de Pacientes</h1>
        <p>Análisis de la base de pacientes y su clasificación.</p>
        
        <hr>

        <div class="row g-4">
            
            {{-- Tarjeta 1: Pacientes Nuevos --}}
            <div class="col-md-4">
                <div class="card bg-success text-white p-3 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-user-plus fa-2x float-end"></i>
                        <h5 class="card-title">Pacientes Nuevos</h5>
                        {{-- La variable $newPatientsCount se pasa desde el controlador --}}
                        <p class="display-4 fw-bold mb-0">{{ $newPatientsCount ?? 0 }}</p>
                        <p class="mb-0">Registrados en los últimos 30 días</p>
                    </div>
                </div>
            </div>

            {{-- Tarjeta 2: Pacientes Recurrentes --}}
            <div class="col-md-4">
                <div class="card bg-primary text-white p-3 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-users fa-2x float-end"></i>
                        <h5 class="card-title">Pacientes Recurrentes</h5>
                        {{-- La variable $recurrentPatientsCount se pasa desde el controlador --}}
                        <p class="display-4 fw-bold mb-0">{{ $recurrentPatientsCount ?? 0 }}</p>
                        <p class="mb-0">Pacientes con más de una cita</p>
                    </div>
                </div>
            </div>

            {{-- Tarjeta 3: Total de Pacientes --}}
            <div class="col-md-4">
                <div class="card bg-info text-white p-3 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-user-injured fa-2x float-end"></i>
                        <h5 class="card-title">Total de la Base</h5>
                        {{-- Suma de los dos conteos --}}
                        <p class="display-4 fw-bold mb-0">{{ ($newPatientsCount ?? 0) + ($recurrentPatientsCount ?? 0) }}</p>
                        <p class="mb-0">Suma total de pacientes activos</p>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Aquí se podrían agregar tablas o gráficos detallados del resumen --}}
    </div>
@endsection