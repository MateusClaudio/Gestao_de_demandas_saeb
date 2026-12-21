<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    protected $table = 'status';

    protected $fillable = ['nome'];

    public function cursos(): HasMany
    {
        return $this->hasMany(Curso::class, 'status_id');
    }
}