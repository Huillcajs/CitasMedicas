@extends('layouts.app') 

@section('title', 'Agendar Nueva Cita')

@section('content')
    <div class="container">
        <h1>➕ Agendar Nueva Cita</h1>
        <p>Completa el formulario para reservar una cita.</p>

        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="patient_id" class="form-label">Paciente:</label>
                    <select name="patient_id" id="patient_id" class="form-control" required>
                        <option value="">-- Selecciona un Paciente --</option>
                        {{-- Esto simula la iteración sobre la colección de pacientes pasada por el controlador --}}
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }} ({{ $patient->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="doctor_id" class="form-label">Médico:</label>
                    <select name="doctor_id" id="doctor_id" class="form-control" required>
                        <option value="">-- Selecciona un Médico --</option>
                        {{-- Esto simula la iteración sobre la colección de médicos pasada por el controlador --}}
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                Dr/a. {{ $doctor->name }} ({{ $doctor->specialty }})
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="scheduled_at" class="form-label">Fecha y Hora de la Cita:</label>
                {{-- Nota: Para mejor UX, aquí se usaría un date-time picker JS --}}
                <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control" value="{{ old('scheduled_at') }}" required>
                @error('scheduled_at') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            
            <div class="mb-4">
                <label for="reason" class="form-label">Motivo de la Cita:</label>
                <textarea name="reason" id="reason" rows="3" class="form-control" required>{{ old('reason') }}</textarea>
                @error('reason') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success">Agendar Cita</button>
            <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection