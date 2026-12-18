<!-- La plantilla principal se llama appp -->
@extends('layouts.app')
<!-- No ponemos la sección del título porque ya está definida en la plantilla principal -->
<!-- La sección contenido se define en la plantilla principal, SE USA SIEMPRE SECTION -->
@section('contenido')
    <h1>Bienvenido a mi aplicación Laravel</h1>
    <p>Este contenido se ha cargado de la plantilla principal</p>
@endsection
