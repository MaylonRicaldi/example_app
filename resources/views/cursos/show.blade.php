{{-- Heredar el código de la plantilla --}}
@extends('layouts.plantilla')

{{-- Modificar el título con parámetro personalizado --}}
@section('title', 'Curso ' . $curso)

{{-- Personalizar el contenido de la página --}}
@section('content')
    <h1>Bienvenido al curso: {{ $curso }}</h1>
@endsection
