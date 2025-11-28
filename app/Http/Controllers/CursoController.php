<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CursoController extends Controller
{
    // Método para mostrar la página principal de los cursos
    public function index() {
        return view('cursos.index');
    }

    // Método para mostrar el formulario de creación de un curso
    public function create() {
        return view('cursos.create');
    }

    // Método para mostrar la información de un curso específico
    public function show($curso) {
        return view('cursos.show', compact('curso'));
    }
}
