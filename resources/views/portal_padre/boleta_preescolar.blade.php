@extends('adminlte::page')

@section('title', 'Boleta de Calificaciones - ' . $preescolarData['grade_title'])

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>
            <i class="fas fa-file-invoice text-success mr-2"></i>
            Boleta Oficial — {{ $preescolarData['grade_title'] }}
        </h1>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('portal_padre.dashboard') }}" class="btn btn-outline-secondary mr-2">
                <i class="fas fa-arrow-left mr-1"></i> Mis Hijos
            </a>
            <a href="{{ route('portal_padre.boleta_pdf', $alumno->id) }}" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf mr-1"></i> Ver / Descargar Boleta PDF Oficial
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('boletas._preescolar_boleta', ['alumno' => $alumno, 'preescolarData' => $preescolarData])

    <div class="text-center mb-4">
        <a href="{{ route('portal_padre.dashboard') }}" class="btn btn-default mr-2">
            <i class="fas fa-arrow-left mr-1"></i> Volver a Mis Hijos
        </a>
        <a href="{{ route('portal_padre.boleta_pdf', $alumno->id) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf mr-1"></i> Descargar Boleta PDF Oficial
        </a>
    </div>
@stop
