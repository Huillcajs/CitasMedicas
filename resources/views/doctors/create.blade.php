@extends('layouts.app') 

@section('title', 'Registrar Nuevo Médico')

@section('content')
    <div class="container">
        <h1>👨‍⚕️ Registrar Nuevo Médico</h1>
        <p>Ingresa la información profesional del nuevo doctor.</p>

        <form action="{{ route('doctors.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Nombre Completo:</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="specialty" class="form-label">Especialidad:</label>
                    <input type="text" name="specialty" id="specialty" class="form-control" value="{{ old('specialty') }}" required>
                    @error('specialty') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="license_number" class="form-label">Número de Licencia/Cédula Profesional:</label>
                    <input type="text" name="license_number" id="license_number" class="form-control" value="{{ old('license_number') }}" required>
                    @error('license_number') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="bio" class="form-label">Biografía / Descripción:</label>
                <textarea name="bio" id="bio" rows="4" class="form-control">{{ old('bio') }}</textarea>
                @error('bio') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-info mt-3">Guardar Médico</button>
            <a href="{{ route('doctors.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection