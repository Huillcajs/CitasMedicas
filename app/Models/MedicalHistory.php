<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalHistory extends Model
{
    use HasFactory;
    protected $fillable = ['appointment_id', 'diagnosis', 'treatment', 'prescription'];

    // Un Historial Médico pertenece a una Cita
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}