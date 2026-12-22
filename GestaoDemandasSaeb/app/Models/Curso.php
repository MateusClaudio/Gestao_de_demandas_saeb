<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = ['nome', 'categoria_id', 'status_id', 'carga_horaria'];

    protected function casts(): array
    {
        return [
            'carga_horaria' => 'float',
        ];
    }

    // Um curso pode ter vários links de cursos
    public function linksCursos(): BelongsToMany
    {
        return $this->belongsToMany(LinksCurso::class, 'curso_link_curso', 'curso_id', 'link_curso_id', 'id', 'id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'curso_user', 'curso_id', 'user_id', 'id', 'id_users')
            ->withTimestamps();
    }
}