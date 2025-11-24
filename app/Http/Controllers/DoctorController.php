<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    /**
     * Muestra una lista de todos los médicos.
     */
    public function index()
    {
        $doctors = Doctor::latest()->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    /**
     * Muestra el formulario para crear un nuevo médico.
     * ESTE ES EL MÉTODO QUE FALTABA.
     */
    public function create()
    {
        // Devuelve la vista que contiene el formulario de creación.
        return view('doctors.create');
    }

    /**
     * Almacena un nuevo médico en la base de datos.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:100',
            'license_number' => 'required|string|unique:doctors,license_number|max:50',
            'bio' => 'nullable|string',
        ]);

        Doctor::create($validatedData);

        return redirect()->route('doctors.index')->with('success', 'Médico registrado exitosamente.');
    }
    
    /**
     * Muestra el perfil de un médico específico.
     */
    public function show(Doctor $doctor)
    {
        // Esto asume que tienes una vista doctors.show para ver los detalles.
        return view('doctors.show', compact('doctor'));
    }
    
    /**
     * Muestra el formulario para editar un médico existente.
     */
    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    /**
     * Actualiza un médico en la base de datos.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:100',
            'license_number' => 'required|string|unique:doctors,license_number,' . $doctor->id . '|max:50',
            'bio' => 'nullable|string',
        ]);
        
        $doctor->update($validatedData);
        
        return redirect()->route('doctors.index')->with('success', 'Información del médico actualizada.');
    }

    /**
     * Elimina un médico de la base de datos.
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Médico eliminado correctamente.');
    }
}
