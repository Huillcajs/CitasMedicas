<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalHistory;
use Illuminate\Http\Request;

class MedicalHistoryController extends Controller
{
    // Mostrar un historial específico (o el de una cita)
    public function show(Appointment $appointment)
    {
        $history = $appointment->history; // Usamos la relación definida en Appointment model
        return view('histories.show', compact('appointment', 'history'));
    }

    // Muestra el formulario para crear un historial (tras completar la cita)
    public function create(Appointment $appointment)
    {
        // Solo permite crear si la cita está 'confirmed' y no tiene historial.
        if ($appointment->status !== 'confirmed' || $appointment->history) {
             return redirect()->route('appointments.show', $appointment)
                              ->with('error', 'La cita no está lista para registrar historial.');
        }
        return view('histories.create', compact('appointment'));
    }

    // Almacena el historial y marca la cita como 'completed'
    public function store(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'prescription' => 'nullable|string',
        ]);

        // 1. Crear el registro del historial
        $history = MedicalHistory::create([
            'appointment_id' => $appointment->id,
            'diagnosis' => $validated['diagnosis'],
            'treatment' => $validated['treatment'],
            'prescription' => $validated['prescription'],
        ]);

        // 2. Marcar la cita como completada
        $appointment->update(['status' => 'completed']);

        return redirect()->route('appointments.show', $appointment)
                         ->with('success', 'Historial médico registrado y cita completada.');
    }
}