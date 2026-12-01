<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionPreescolar extends Model
{
    use HasFactory;

    protected $table = 'evaluaciones_preescolar';

    protected $fillable = [
        'alumno_id',
        'ciclo',
        'grado',
        'rubro_key',
        'trimestre',
        'valor',
        'updated_by',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
