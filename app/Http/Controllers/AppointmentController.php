<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentConfirmation;
class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);
            
        return view('appointments.index', compact('appointments'));
    }

    // Guardar una nueva cita
    public function store(Request $request)
    {
        // 1. Validación de datos
        $validatedData = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'scheduled_at' => 'required|date|after:now',
            'reason' => 'required|string|max:255',
        ]);

        // 2. Creación del registro
        $appointment = Appointment::create($validatedData);

        // 3. Lógica de Comunicación (Asumiendo que el Patient tiene un email válido)
        try {
            // Recargamos las relaciones para el email
            $appointment->load(['patient', 'doctor']);
            Mail::to($appointment->patient->email)->send(new AppointmentConfirmation($appointment));
        } catch (\Exception $e) {
            // Manejar error de envío de email (log, notificar al administrador, etc.)
        }

        // 4. Redirección
        return redirect()->route('appointments.index')->with('success', 'Cita agendada y confirmación enviada por email.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $patients = Patient::all(); // Necesitas la lista completa
        $doctors = Doctor::all(); // Necesitas la lista completa
        
        return view('appointments.create', compact('patients', 'doctors'));
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
