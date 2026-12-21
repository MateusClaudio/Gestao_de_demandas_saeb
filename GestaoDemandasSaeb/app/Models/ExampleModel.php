<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// - `$table` — só quando o nome não segue a convenção (plural snake_case do nome da classe)
// - `$primaryKey` — só quando a PK não é`id` (agora não precisamos em nenhuma! é o benefício da padronização)
// - `$fillable` — quais colunas podem ser preenchidas em massa (`create` /`update` )
// - Métodos de relacionamento —`belongsTo` ,`hasMany` ,`belongsToMany`
// - `casts()` — converte tipos (ex:`carga_horaria` → float)

class ExampleModel extends Model
{
    // Indica a tabela que será utilizada
    protected $table = 'example_models';

    // Indica quais colunas podem ser cadastradas
    protected $fillable = ['name', 'email', 'matricula', 'password'];

    // Indica qual coluna será utilizada como chave primária
    protected $primaryKey = 'id';
}
