<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Doctor;
use App\Models\Patient;

class ReportController extends Controller
{
// App/Http/Controllers/ReportController.php

public function index()
    {
        // 1. Suma Total de Pacientes
        $total_patients = Patient::count();
        
        // 2. Suma Total de Doctores
        $total_doctors = Doctor::count();
        
        // 3. Suma Total de Citas (Histórico)
        $total_appointments = Appointment::count();
        
        // 4. Conteo de Citas Pendientes (Asumiendo que el campo es 'status')
        $pending_appointments = Appointment::where('status', 'pendiente')->count();

        // Puedes añadir más métricas relevantes aquí, como 'citas_canceladas' o 'ingresos_mes'

        return view('reports.index', compact(
            'total_patients', 
            'total_doctors', 
            'total_appointments',
            'pending_appointments'
        ));
    }

    // Reporte de Rendimiento por Médico (Appointments completed vs cancelled)
    public function doctorPerformance(Request $request)
    {
        // Validar el rango de fechas si es necesario
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Consulta de agregación usando SQL (DB::table)
        $performance = Appointment::select('doctor_id', DB::raw('count(id) as total_appointments'))
            ->selectRaw('SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_count')
            ->selectRaw('SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled_count')
            ->with('doctor') // Cargar el nombre del médico
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('scheduled_at', [$startDate, $endDate]);
            })
            ->groupBy('doctor_id')
            ->orderBy('completed_count', 'desc')
            ->get();

        return view('reports.performance', compact('performance', 'startDate', 'endDate'));
    }

    public function summary()
    {
        // En esta función, deberías consultar la base de datos para obtener 
        // los datos que resumen, como conteo de pacientes nuevos, 
        // distribución por edad, etc.

        // Datos de ejemplo
        $newPatientsCount = Patient::count();
        $recurrentPatientsCount = 1;

        return view('reports.summary', compact('newPatientsCount', 'recurrentPatientsCount'));
    }
}
