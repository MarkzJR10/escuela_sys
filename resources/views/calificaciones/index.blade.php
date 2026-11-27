@extends('adminlte::page')

@section('title', 'Calificaciones')

@section('content_header')
    <h1>{{ $isTeacher ? 'Captura de Calificaciones' : 'Gestión de Calificaciones' }}</h1>
@stop

@section('content')
    <div class="card card-outline {{ $isTeacher ? 'card-primary' : 'card-info' }}">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <h3 class="card-title font-weight-bold text-dark">
                        @if($isTeacher)
                            <i class="fas fa-chalkboard-teacher mr-1 text-primary"></i> Mis Grupos y Materias
                        @else
                            <i class="fas fa-filter mr-1 text-info"></i> Filtro de Calificaciones
                        @endif
                    </h3>
                </div>
                <div class="col-md-7">
                    @if($isTeacher)
                        {{-- Para el Maestro: 1 solo select con sus asignaciones (materia - gradogrupo) --}}
                        <form action="{{ route('calificaciones.index') }}" method="GET" class="form-inline float-right">
                            <label for="asignacion" class="mr-2 font-weight-bold text-dark">
                                <i class="fas fa-book-reader mr-1 text-primary"></i> Asignación:
                            </label>
                            <select name="asignacion" id="asignacion" class="form-control font-weight-bold" onchange="this.form.submit()" style="min-width: 300px;" {{ $asignacionesDocente->isEmpty() ? 'disabled' : '' }}>
                                @if($asignacionesDocente->isEmpty())
                                    <option value="">-- Sin asignaciones de materias/grupos --</option>
                                @else
                                    @foreach($asignacionesDocente as $asig)
                                        <option value="{{ $asig['key'] }}" {{ ($asignacionKey == $asig['key']) ? 'selected' : '' }}>
                                            {{ $asig['label'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </form>
                    @else
                        {{-- Para Administradores y Coordinadores: selects separados de Grupo y Materia --}}
                        @php
                            $selectedGG = $gradoGrupos->firstWhere('id', $grado_grupo_id);
                            $gradoActivo = $selectedGG ? $selectedGG->grado : null;
                        @endphp
                        <form action="{{ route('calificaciones.index') }}" method="GET" class="form-inline float-right">
                            <select name="grado_grupo_id" id="filter-grado-grupo" class="form-control mr-2">
                                <option value="" data-grado="">-- Grupo --</option>
                                @foreach($gradoGrupos as $gg)
                                    <option value="{{ $gg->id }}" data-grado="{{ $gg->grado }}" {{ ($grado_grupo_id == $gg->id) ? 'selected' : '' }}>
                                        {{ $gg->grado }} "{{ $gg->grupo }}"
                                    </option>
                                @endforeach
                            </select>
                            <select name="materia_id" id="filter-materia" class="form-control mr-2">
                                <option value="">-- Materia --</option>
                                @foreach($materias as $m)
                                    @if(!$gradoActivo || empty($m->grado) || $m->grado == $gradoActivo)
                                        <option value="{{ $m->id }}" data-grado="{{ $m->grado }}" {{ ($materia_id == $m->id) ? 'selected' : '' }}>
                                            {{ $m->nombre_con_grado ?? $m->nombre }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-default"><i class="fas fa-filter"></i> Filtrar</button>
                            @if(request()->anyFilled(['grado_grupo_id', 'materia_id', 'asignacion']))
                                <a href="{{ route('calificaciones.index') }}" class="btn btn-link">Limpiar</a>
                            @endif
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-check"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-ban"></i> {{ session('error') }}
                </div>
            @endif

            @if($isTeacher)
                @if($asignacionesDocente->isEmpty())
                    <div class="alert alert-warning">
                        <h5><i class="icon fas fa-exclamation-triangle"></i> Sin asignaciones activas</h5>
                        No tienes materias ni grupos asignados actualmente. Solicita al administrador que registre tus clases en <strong>Asignar Maestro-Materia</strong>.
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i> Captura o actualiza las notas directamente en las casillas correspondientes y haz clic en <strong>Guardar Calificaciones</strong>.
                    </div>
                @endif
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-1"></i> <strong>Nota:</strong> Para capturar o editar calificaciones, seleccione un Grupo y una Materia en el filtro superior.
                </div>
            @endif

            @php
                $isFiltering = (!empty($materia_id) && !empty($grado_grupo_id)) || request()->filled('alumno_id');
                $canCapture = Auth::user()->hasAnyRole(['administrador', 'coordinador', 'profesor', 'maestro']);
            @endphp

            @if($isFiltering && $canCapture)
                <form action="{{ route('calificaciones.bulk_store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="grado_grupo_id" value="{{ $grado_grupo_id }}">
                    <input type="hidden" name="materia_id" value="{{ $materia_id }}">
                    @if($isTeacher && $asignacionKey)
                        <input type="hidden" name="asignacion" value="{{ $asignacionKey }}">
                    @endif
            @endif

            <table id="calificaciones-table" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 75px;">No. Lista</th>
                        <th>Alumno</th>
                        <th>Materia</th>
                        <th class="text-center" style="width: 110px">T1</th>
                        <th class="text-center" style="width: 110px">T2</th>
                        <th class="text-center" style="width: 110px">T3</th>
                        <th>Última Actualización</th>
                        @if(!$isFiltering) <th class="text-center" style="width: 100px">Acciones</th> @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                    @php
                        $isRowExtra = $row['materia'] && $row['materia']->is_extracurricular;
                        $isRowDaysAbsent = $row['materia'] && $row['materia']->is_days_absent;
                        $extraOptions = ['A' => 'A (Excellent)', 'B' => 'B (Satisfactory)', 'C' => 'C (Average)', 'D' => 'D (Unsatisfactory)'];
                    @endphp
                    <tr>
                        <td class="text-center align-middle font-weight-bold" data-order="{{ $row['alumno']->numero_lista ?? 999999 }}">
                            <span class="badge badge-secondary px-2 py-1" style="font-size: 0.9rem;">
                                {{ $row['alumno']->numero_lista ?? '-' }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <span class="font-weight-bold text-dark">
                                {{ $row['alumno']->apellido_paterno }} {{ $row['alumno']->apellido_materno }} {{ $row['alumno']->nombre }}
                            </span>
                            <br>
                            <small class="text-muted">
                                Matrícula: {{ $row['alumno']->matricula ?? 'S/N' }} | 
                                Grupo: {{ $row['alumno']->gradoGrupo->grado ?? '' }} "{{ $row['alumno']->gradoGrupo->grupo ?? '' }}"
                            </small>
                        </td>
                        <td class="align-middle">
                            <span class="badge badge-light border px-2 py-1 font-weight-bold">
                                {{ $row['materia']->nombre }}
                            </span>
                            @if($isRowExtra)
                                <span class="badge badge-info ml-1" title="Calificación por letra: A, B, C, D">Extracurricular (A-D)</span>
                            @elseif($isRowDaysAbsent)
                                <span class="badge badge-warning ml-1" title="Inasistencias del alumno en el periodo">Inasistencias (Faltas)</span>
                            @endif
                        </td>
                        @foreach([1 => 't1', 2 => 't2', 3 => 't3'] as $trimNum => $tKey)
                        <td class="text-center align-middle">
                            @if($isFiltering && $canCapture)
                                @if($isRowExtra)
                                    @php
                                        $currentLetter = $row[$tKey] ? $row[$tKey]->letra_extracurricular : '';
                                    @endphp
                                    <select name="notas[{{ $row['alumno']->id }}][{{ $trimNum }}]"
                                            class="form-control form-control-sm text-center font-weight-bold"
                                            {{ !($periodosControl[$trimNum] ?? false) && !Auth::user()->hasAnyRole(['administrador', 'coordinador']) ? 'disabled title=Periodo_Cerrado' : '' }}>
                                        <option value="">--</option>
                                        @foreach(['A', 'B', 'C', 'D'] as $letter)
                                            <option value="{{ $letter }}" {{ $currentLetter === $letter ? 'selected' : '' }}>{{ $letter }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="number" 
                                           step="{{ $isRowDaysAbsent ? '1' : '0.1' }}" 
                                           min="0" 
                                           max="{{ $isRowDaysAbsent ? '365' : '10' }}" 
                                           name="notas[{{ $row['alumno']->id }}][{{ $trimNum }}]" 
                                           class="form-control form-control-sm text-center font-weight-bold" 
                                           placeholder="{{ $isRowDaysAbsent ? '0' : '-' }}"
                                           value="{{ $row[$tKey] ? ($isRowDaysAbsent && $row[$tKey]->puntaje !== null ? (int)$row[$tKey]->puntaje : $row[$tKey]->puntaje) : '' }}"
                                           {{ !($periodosControl[$trimNum] ?? false) && !Auth::user()->hasAnyRole(['administrador', 'coordinador']) ? 'disabled title=Periodo_Cerrado' : '' }}>
                                @endif
                            @elseif($row[$tKey])
                                @if($isRowExtra)
                                    @php $let = $row[$tKey]->letra_extracurricular; @endphp
                                    <span class="badge {{ in_array($let, ['A', 'B', 'C']) ? 'badge-success' : 'badge-danger' }} px-2 py-1 font-weight-bold" style="font-size: 0.95rem;">
                                        {{ $let ?: '-' }}
                                    </span>
                                @elseif($isRowDaysAbsent)
                                    <span class="badge badge-light border px-2 py-1 font-weight-bold" style="font-size: 0.95rem;">
                                        {{ (int)$row[$tKey]->puntaje }} faltas
                                    </span>
                                @else
                                    <span class="badge {{ $row[$tKey]->puntaje >= 6 ? 'badge-success' : 'badge-danger' }} px-2 py-1 font-weight-bold" style="font-size: 0.95rem;">
                                        {{ number_format($row[$tKey]->puntaje, 1) }}
                                    </span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="align-middle">
                            <small class="text-muted">
                                {{ $row['ultima'] ? $row['ultima']->format('d/m/Y H:i') : 'Sin registro' }}
                            </small>
                        </td>
                        @if(!$isFiltering)
                        <td class="text-center align-middle">
                            @hasanyrole('administrador|coordinador')
                                <a href="{{ route('calificaciones.index', ['alumno_id' => $row['alumno']->id, 'materia_id' => $row['materia']->id, 'grado_grupo_id' => $row['alumno']->grado_grupo_id]) }}" class="btn btn-primary btn-sm" title="Editar calificación">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endhasanyrole
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $isFiltering ? 7 : 8 }}" class="text-center text-muted py-4">
                            No hay alumnos o calificaciones registradas con estos filtros.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($isFiltering && $canCapture && count($data) > 0)
                <div class="mt-3">
                    <button type="submit" class="btn btn-success float-right font-weight-bold px-4 py-2 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Guardar Calificaciones
                    </button>
                    @if(!$isTeacher)
                        <a href="{{ route('calificaciones.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Quitar Filtros
                        </a>
                    @endif
                </div>
                </form>
            @endif
        </div>
    </div>
@stop

@section('plugins.Datatables', true)

@section('js')
<script>
    $(document).ready(function() {
        $('#calificaciones-table').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
            },
            "order": [[0, "asc"]],
            "pageLength": 25,
            "responsive": true
        });

        @if(!$isTeacher)
        @php
            $materiasJson = $materias->map(function($m) {
                return [
                    'id' => $m->id,
                    'grado' => (string) ($m->grado ?? ''),
                    'label' => $m->nombre_con_grado ?? $m->nombre,
                ];
            })->values();
        @endphp
        var allMaterias = @json($materiasJson);

        $('#filter-grado-grupo').on('change', function() {
            var selectedGrado = String($(this).find('option:selected').data('grado') || '');
            var $materiaSelect = $('#filter-materia');
            var currentMateriaId = String($materiaSelect.val() || '');

            $materiaSelect.empty();
            $materiaSelect.append('<option value="">-- Materia --</option>');

            allMaterias.forEach(function(m) {
                if (!selectedGrado || !m.grado || m.grado === selectedGrado) {
                    var isSelected = (String(m.id) === currentMateriaId) ? ' selected' : '';
                    $materiaSelect.append(
                        $('<option>', {
                            value: m.id,
                            text: m.label,
                            'data-grado': m.grado
                        }).prop('selected', String(m.id) === currentMateriaId)
                    );
                }
            });
        });
        @endif
    });
</script>
@stop
