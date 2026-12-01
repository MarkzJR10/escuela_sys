@extends('adminlte::page')

@section('title', 'Boletas - Buscar Alumno')

@section('content_header')
    <h1>Gestión de Boletas de Calificaciones</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Buscar Alumnos por Grado</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('boletas.index') }}" method="GET" class="mb-4">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label for="grado_grupo_id">Grado y Grupo</label>
                            <select name="grado_grupo_id" id="grado_grupo_id" class="form-control" required>
                                <option value="">Seleccione un grupo...</option>
                                @foreach($gradoGrupos as $grupo)
                                    <option value="{{ $grupo->id }}" {{ request('grado_grupo_id') == $grupo->id ? 'selected' : '' }}>
                                        {{ $grupo->grado }} "{{ $grupo->grupo }}"
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Buscar</button>
                        </div>
                    </div>
                </form>

                @if($alumnos->count() > 0)
                    <table id="boletas-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 80px;">No. Lista</th>
                                <th>Matrícula</th>
                                <th>Alumno</th>
                                <th width="350px">Acciones de Boleta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alumnos as $alumno)
                                <tr>
                                    <td class="text-center font-weight-bold" data-order="{{ $alumno->numero_lista ?? 999999 }}">
                                        <span class="badge badge-secondary px-2 py-1" style="font-size: 0.9rem;">
                                            {{ $alumno->numero_lista ?? '-' }}
                                        </span>
                                    </td>
                                    <td>{{ $alumno->matricula }}</td>
                                    <td>{{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }} {{ $alumno->nombre }}</td>
                                    <td>
                                        @php $isBkPreescolar = \App\Services\PreescolarBoletaService::usesCustomRubric($alumno); @endphp
                                        <div class="btn-group">
                                            <a href="{{ route('boletas.show', $alumno->id) }}" class="btn btn-sm btn-success" title="Ver Boleta Actual">
                                                <i class="fas fa-file-invoice"></i> Boleta
                                            </a>
                                            <a href="{{ route('boletas.pdf', $alumno->id) }}" class="btn btn-sm btn-danger" target="_blank" title="Descargar Boleta en PDF">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                            @if($isBkPreescolar)
                                                <a href="{{ route('calificaciones.preescolar.edit', $alumno->id) }}" class="btn btn-sm btn-warning font-weight-bold" title="Capturar Evaluación Preescolar (G / W / NI)">
                                                    <i class="fas fa-edit"></i> Evaluar (G/W/NI)
                                                </a>
                                            @else
                                                <a href="{{ route('boletas.kardex', $alumno->id) }}" class="btn btn-sm btn-primary" title="Historial Académico (Kardex)">
                                                    <i class="fas fa-graduation-cap"></i> Kardex
                                                </a>
                                                <a href="{{ route('boletas.gestionar', $alumno->id) }}" class="btn btn-sm btn-info" title="Gestionar Materias">
                                                    <i class="fas fa-book"></i>
                                                </a>
                                                <a href="{{ route('boletas.edit', $alumno->id) }}" class="btn btn-sm btn-warning" title="Capturar Calificaciones">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif(request()->has('grado_grupo_id'))
                    <div class="alert alert-warning">
                        No se encontraron alumnos en este grupo.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop

@section('plugins.Datatables', true)

@section('js')
<script>
    $(document).ready(function() {
        if ($('#boletas-table').length) {
            $('#boletas-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
                },
                "order": [[0, "asc"]],
                "pageLength": 10,
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": 3 }
                ]
            });
        }
    });
</script>
@stop
