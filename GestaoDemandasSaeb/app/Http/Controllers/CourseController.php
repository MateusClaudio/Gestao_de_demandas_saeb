<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Curso
    public function iframe()
    {
        return view('components.course');
    }
}
