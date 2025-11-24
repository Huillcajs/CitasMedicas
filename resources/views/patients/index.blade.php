@extends('layouts.app') 

@section('title', 'Listado de Pacientes')

@section('content')
    <div class="container">
        <h1>👥 Pacientes Registrados</h1>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('patients.create') }}" class="btn btn-primary">➕ Registrar Nuevo Paciente</a>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>F. Nacimiento</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->email }}</td>
                        <td>{{ $patient->phone_number ?? 'N/A' }}</td>
                        <td>{{ $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->format('d/m/Y') : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info">Ver Ficha</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay pacientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $patients->links() }}
    </div>
@endsection