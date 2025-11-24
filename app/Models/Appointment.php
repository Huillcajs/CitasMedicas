<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    
    // ** AQUÍ ESTÁ LA SOLUCIÓN **
    protected $fillable = [
        'patient_id',   // ¡Campo Agregado!
        'doctor_id',    // Necesario para la asignación masiva de la cita
        'scheduled_at', 
        'reason', 
        'status', 
        'notes'
    ];
    // ************************

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    
    public function history()
    {
        return $this->hasOne(MedicalHistory::class);
    }
}
