@extends('adminlte::page')

@section('title', 'Boleta ' . $preescolarData['grade_title'] . ' - ' . $alumno->matricula)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>
            <i class="fas fa-file-invoice text-success mr-2"></i>
            Boleta de Preescolar — {{ $preescolarData['grade_title'] }}
        </h1>
        <div class="mt-2 mt-md-0">
            @hasanyrole('administrador|coordinador|profesor|maestro')
                <a href="{{ route('calificaciones.preescolar.edit', $alumno->id) }}" class="btn btn-primary mr-2">
                    <i class="fas fa-edit mr-1"></i> Capturar / Editar Evaluación
                </a>
            @endhasanyrole
            <a href="{{ route('boletas.pdf', $alumno->id) }}" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf mr-1"></i> Ver / Descargar Boleta PDF Oficial
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('boletas._preescolar_boleta', ['alumno' => $alumno, 'preescolarData' => $preescolarData])

    <div class="text-center mb-4">
        <a href="{{ route('boletas.index', ['grado_grupo_id' => $alumno->grado_grupo_id]) }}" class="btn btn-default mr-2">
            <i class="fas fa-arrow-left mr-1"></i> Volver a Boletas
        </a>
        <a href="{{ route('boletas.pdf', $alumno->id) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf mr-1"></i> Descargar Boleta PDF Oficial
        </a>
    </div>
@stop
