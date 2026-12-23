<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscrito;
use App\Models\Curso;
use Illuminate\Support\Facades\DB;

class PerformanceController extends Controller
{

    public function index()
    {
        $totalCursos = DB::table('cursos')->count();
        // dd($totalCursos);

        $cursosFinalizados = DB::table('cursos')
        ->join('inscritos', 'cursos.id', '=', 'inscritos.curso_id')
        ->select(DB::raw('count(*) as status_id'))
        ->where('status_id', '1')
        ->distinct()->get();
        // dd($cursosFinalizados);

        $cursosEmAndamento = DB::table('cursos')
        ->join('inscritos', 'cursos.id', '=', 'inscritos.curso_id')
        ->select(DB::raw('count(*) as status_id'))
        ->where('status_id', '2')
        ->distinct()->get();
        // dd($cursosEmAndamento);

        $cursosPendentes = DB::table('cursos')
        ->join('inscritos', 'cursos.id', '=', 'inscritos.curso_id')
        ->select(DB::raw('count(*) as status_id'))
        ->where('status_id', '3')
        ->distinct()->get();
        // dd($cursosPendentes);

        return view('components.performance', [
            'totalCursos' => $totalCursos,
            'cursosFinalizados' => $cursosFinalizados,
            'cursosEmAndamento' => $cursosEmAndamento,
            'cursosPendentes' => $cursosPendentes,
        ]);
    }
}
