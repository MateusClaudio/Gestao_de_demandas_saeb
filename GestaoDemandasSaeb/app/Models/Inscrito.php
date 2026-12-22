<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscrito extends Model
{
    protected $table = 'inscritos';

    protected $fillable = ['user_id', 'curso_id', 'status_id', 'horas_estudadas'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
    
}
