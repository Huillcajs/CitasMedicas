@extends('layouts.app')

@section('title', 'Registrar Historial Médico')

@section('content')
    <div class="container">
        <h1>🩺 Historial Médico para Cita #{{ $appointment->id }}</h1>
        
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="details mb-4">
            <p><strong>Paciente:</strong> {{ $appointment->patient->name }}</p>
            <p><strong>Médico:</strong> {{ $appointment->doctor->name }} ({{ $appointment->doctor->specialty }})</p>
            <p><strong>Motivo:</strong> {{ $appointment->reason }}</p>
            <p><strong>Fecha:</strong> {{ $appointment->scheduled_at->format('d/m/Y H:i') }}</p>
        </div>

        <form action="{{ route('histories.store', $appointment) }}" method="POST">
            @csrf
            
            <div class="form-group mb-3">
                <label for="diagnosis">Diagnóstico:</label>
                <textarea name="diagnosis" id="diagnosis" rows="4" class="form-control" required>{{ old('diagnosis') }}</textarea>
                @error('diagnosis') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            
            <div class="form-group mb-3">
                <label for="treatment">Tratamiento / Procedimiento:</label>
                <textarea name="treatment" id="treatment" rows="4" class="form-control" required>{{ old('treatment') }}</textarea>
                @error('treatment') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="prescription">Prescripción / Medicamentos (Opcional):</label>
                <textarea name="prescription" id="prescription" rows="3" class="form-control">{{ old('prescription') }}</textarea>
                @error('prescription') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success mt-3">Guardar Historial y Completar Cita</button>
            <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-link">Cancelar</a>
        </form>
    </div>
@endsection