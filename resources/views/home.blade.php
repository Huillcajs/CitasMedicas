@extends('layouts.app') 

@section('title', 'Dashboard de Gestión Clínica')

@section('content')
    <div class="container-fluid py-4">
        <h1 class="mb-4">🖥️ Gestión de Citas Médicas</h1>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="card bg-primary text-white p-3 shadow-sm">
                    <h3>Citas Pendientes</h3>
                    {{-- Simulando una consulta de conteo --}}
                    <p class="h2">15</p> 
                    <small>Citas en estado 'pending' o 'confirmed' hoy.</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white p-3 shadow-sm">
                    <h3>Pacientes Registrados</h3>
                    <p class="h2">850</p>
                    <small>Total de pacientes en el sistema.</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white p-3 shadow-sm">
                    <h3>Médicos Activos</h3>
                    <p class="h2">12</p>
                    <small>Profesionales disponibles.</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white p-3 shadow-sm">
                    <h3>Citas Canceladas</h3>
                    <p class="h2">3</p>
                    <small>Citas canceladas esta semana.</small>
                </div>
            </div>
        </div>

        <h2 class="mb-3">Módulos de Gestión</h2>
        <div class="row">
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h3 class="card-title">📅 Agenda de Citas</h3>
                        <p class="card-text">Gestión completa de citas, estados (confirmada, cancelada, completada) y agendamiento.</p>
                        <a href="{{ route('appointments.index') }}" class="btn btn-outline-primary w-100 mb-2">Ver Agenda Completa</a>
                        <a href="{{ route('appointments.create') }}" class="btn btn-primary w-100">Agendar Nueva Cita</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h3 class="card-title">👥 Pacientes y Fichas</h3>
                        <p class="card-text">Administración de la base de datos de pacientes, contactos y acceso a su historial médico.</p>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-success w-100 mb-2">Gestionar Pacientes</a>
                        <a href="{{ route('patients.create') }}" class="btn btn-success w-100">Registrar Nuevo Paciente</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h3 class="card-title">👨‍⚕️ Médicos y Personal</h3>
                        <p class="card-text">Administración de profesionales, especialidades y licencias, y gestión de usuarios (secretarias).</p>
                        <a href="{{ route('doctors.index') }}" class="btn btn-outline-info w-100 mb-2">Gestionar Médicos</a>
                        <a href="{{ route('doctors.create') }}" class="btn btn-info w-100">Añadir Médico</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h3 class="card-title">📊 Reportes y Analíticas</h3>
                        <p class="card-text">Generación de informes de rendimiento, citas completadas, cancelaciones y uso de recursos.</p>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-warning w-100 mb-2">Ver Panel de Reportes</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection