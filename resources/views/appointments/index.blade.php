@extends('layouts.app') 

@section('title', 'Agenda de Citas')

@section('content')
    <div class="container">
        <h1>📅 Agenda de Citas</h1>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">➕ Agendar Nueva Cita</a>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Paciente</th>
                    <th>Médico</th>
                    <th>Especialidad</th>
                    <th>Fecha/Hora</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->id }}</td>
                        <td>{{ $appointment->patient->name }}</td>
                        <td>{{ $appointment->doctor->name }}</td>
                        <td>{{ $appointment->doctor->specialty }}</td>
                        <td>{{ $appointment->scheduled_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ 
                                $appointment->status == 'confirmed' ? 'success' : 
                                ($appointment->status == 'pending' ? 'warning' : 
                                ($appointment->status == 'cancelled' ? 'danger' : 'info')) 
                            }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-info">Ver</a>
                            @if ($appointment->status == 'confirmed' && !$appointment->history)
                                <a href="{{ route('histories.create', $appointment) }}" class="btn btn-sm btn-secondary">Completar</a>
                            @endif
                            {{-- Botón de Cancelar/Editar... --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay citas agendadas en este momento.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection