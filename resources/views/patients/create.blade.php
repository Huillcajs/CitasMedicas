@extends('layouts.app') 

@section('title', 'Registrar Nuevo Paciente')

@section('content')
    <div class="container">
        <h1>👤 Registrar Nuevo Paciente</h1>
        <p>Ingresa la información de contacto y datos básicos del paciente.</p>

        <form action="{{ route('patients.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Nombre Completo:</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico:</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="phone_number" class="form-label">Teléfono:</label>
                    <input type="text" name="phone_number" id="phone_number" class="form-control" value="{{ old('phone_number') }}">
                    @error('phone_number') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="date_of_birth" class="form-label">Fecha de Nacimiento:</label>
                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                    @error('date_of_birth') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Guardar Paciente</button>
            <a href="{{ route('patients.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection