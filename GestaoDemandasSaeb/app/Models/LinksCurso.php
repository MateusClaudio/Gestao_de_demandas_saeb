<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LinksCurso extends Model
{
    protected $table = 'linksCursos';

    protected $fillable = ['curso_id', 'titulo', 'url'];

    // Um curso pode ter vários links de cursos
    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }
}
