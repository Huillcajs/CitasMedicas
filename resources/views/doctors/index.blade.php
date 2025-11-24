@extends('layouts.app') 

@section('title', 'Listado de Médicos')

@section('content')
    <div class="container">
        <h1>👨‍⚕️ Médicos de la Clínica</h1>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('doctors.create') }}" class="btn btn-info text-white">➕ Añadir Nuevo Médico</a>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Especialidad</th>
                    <th>Licencia</th>
                    <th>Bio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($doctors as $doctor)
                    <tr>
                        <td>{{ $doctor->name }}</td>
                        <td>{{ $doctor->specialty }}</td>
                        <td>{{ $doctor->license_number }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($doctor->bio, 50) }}</td>
                        <td>
                            <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-sm btn-info">Ver Perfil</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay médicos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $doctors->links() }}
    </div>
@endsection