@extends('adminlte::page')

@section('title', 'Captura Evaluación ' . $preescolarData['grade_title'] . ' - ' . $alumno->matricula)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-0">
                <i class="fas fa-child text-primary mr-2"></i>
                Evaluación {{ $preescolarData['grade_title'] }}
                <small class="text-muted" style="font-size: 0.65em;">({{ $preescolarData['ciclo'] }} SCHOOL YEAR)</small>
            </h1>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('calificaciones.index', ['grado_grupo_id' => $alumno->grado_grupo_id]) }}" class="btn btn-secondary mr-1">
                <i class="fas fa-arrow-left mr-1"></i> Lista del Grupo
            </a>
            <a href="{{ route('boletas.show', $alumno->id) }}" class="btn btn-success mr-1">
                <i class="fas fa-file-invoice mr-1"></i> Ver Boleta
            </a>
            <a href="{{ route('boletas.pdf', $alumno->id) }}" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf mr-1"></i> PDF Oficial
            </a>
        </div>
    </div>
@stop

@section('content')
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
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Navegación rápida entre alumnos del grupo + Encabezado del alumno -->
    <div class="card card-outline card-primary shadow-sm mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center mb-3">
                <div class="col-md-7">
                    <div class="d-flex align-items-center flex-wrap">
                        <span class="badge badge-primary mr-2 px-2 py-1" style="font-size: 0.9rem;">
                            #{{ $preescolarData['list_number'] }}
                        </span>
                        <h4 class="mb-0 font-weight-bold text-dark mr-3">
                            {{ $preescolarData['nombre_oficial'] }}
                        </h4>
                        <span class="badge badge-light border mr-2">ID: {{ $alumno->matricula }}</span>
                        <span class="badge badge-info">{{ $preescolarData['grade_title'] }} ({{ $preescolarData['grado_code'] }} "{{ $preescolarData['grupo'] }}")</span>
                    </div>
                    <small class="text-muted">
                        <strong>Homeroom Teacher:</strong> {{ $preescolarData['maestro_oficial'] }}
                        &nbsp;|&nbsp;
                        <strong>Avance:</strong>
                        T1: {{ $preescolarData['filled_counts'][1] }}/{{ $preescolarData['total_items'] }} &middot;
                        T2: {{ $preescolarData['filled_counts'][2] }}/{{ $preescolarData['total_items'] }} &middot;
                        T3: {{ $preescolarData['filled_counts'][3] }}/{{ $preescolarData['total_items'] }}
                    </small>
                </div>
                <div class="col-md-5 mt-2 mt-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            @if($prevAlumno)
                                <a href="{{ route('calificaciones.preescolar.edit', $prevAlumno->id) }}" class="btn btn-outline-secondary" title="Alumno anterior">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            @else
                                <button type="button" class="btn btn-outline-secondary" disabled><i class="fas fa-chevron-left"></i></button>
                            @endif
                        </div>
                        <select id="quick-student-switcher" class="form-control font-weight-bold">
                            @foreach($companeros as $comp)
                                <option value="{{ route('calificaciones.preescolar.edit', $comp->id) }}" {{ $comp->id === $alumno->id ? 'selected' : '' }}>
                                    #{{ $comp->numero_lista ?? '-' }} - {{ $comp->apellido_paterno }} {{ $comp->apellido_materno }} {{ $comp->nombre }} ({{ $comp->matricula }})
                                </option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            @if($nextAlumno)
                                <a href="{{ route('calificaciones.preescolar.edit', $nextAlumno->id) }}" class="btn btn-outline-secondary" title="Siguiente alumno">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            @else
                                <button type="button" class="btn btn-outline-secondary" disabled><i class="fas fa-chevron-right"></i></button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leyenda oficial de evaluación y estado de trimestres -->
            <div class="d-flex justify-content-between align-items-center flex-wrap border-top pt-2">
                <div>
                    <strong class="mr-2 text-dark">EVALUATION KEY:</strong>
                    <span class="badge badge-success px-2 py-1 mr-1">G = GOOD PROGRESS</span>
                    <span class="badge badge-warning px-2 py-1 mr-1">W = WORKING ON SKILL</span>
                    <span class="badge badge-danger px-2 py-1">NI = NEEDS IMPROVEMENT</span>
                </div>
                <div class="mt-2 mt-md-0">
                    <small class="text-muted mr-2"><strong>Periodos:</strong></small>
                    @foreach([1, 2, 3] as $tNum)
                        @php $isOpen = ($periodosControl[$tNum] ?? false) || $canEditAnyPeriod; @endphp
                        <span class="badge {{ ($periodosControl[$tNum] ?? false) ? 'badge-success' : ($canEditAnyPeriod ? 'badge-info' : 'badge-secondary') }} mr-1">
                            T{{ $tNum }}: {{ ($periodosControl[$tNum] ?? false) ? 'Abierto' : ($canEditAnyPeriod ? 'Cerrado (Admin)' : 'Cerrado') }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('calificaciones.preescolar.save', $alumno->id) }}" method="POST" id="preescolar-form">
        @csrf
        @if($nextAlumno)
            <input type="hidden" name="next_alumno_id" value="{{ $nextAlumno->id }}">
        @endif

        <div class="row">
            @foreach($preescolarData['sections'] as $section)
                <div class="col-lg-6 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 1rem;">
                                <i class="{{ $section['icon'] ?? 'fas fa-check-circle' }} text-primary mr-2"></i>
                                {{ $section['title'] }}
                                <small class="text-muted font-weight-normal ml-1">({{ $section['title_es'] }})</small>
                            </h3>
                            <span class="badge badge-light border">{{ count($section['items']) }} rubros</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover mb-0">
                                    <thead class="bg-light text-center">
                                        <tr>
                                            <th class="text-left pl-3">Habilidad / Skill</th>
                                            <th style="width: 78px;">T1</th>
                                            <th style="width: 78px;">T2</th>
                                            <th style="width: 78px;">T3</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($section['items'] as $item)
                                            <tr>
                                                <td class="align-middle pl-3" style="font-size: 0.92rem;">
                                                    {{ $item['label'] }}
                                                </td>
                                                @foreach([1 => 't1', 2 => 't2', 3 => 't3'] as $tNum => $tKey)
                                                    @php
                                                        $canEditTrim = ($periodosControl[$tNum] ?? false) || $canEditAnyPeriod;
                                                        $currentVal = old("rubros.{$item['key']}.{$tNum}", $item[$tKey] ?? '');
                                                    @endphp
                                                    <td class="text-center align-middle p-1">
                                                        <select name="rubros[{{ $item['key'] }}][{{ $tNum }}]"
                                                                class="form-control form-control-sm text-center font-weight-bold skill-select"
                                                                data-val="{{ $currentVal }}"
                                                                {{ !$canEditTrim ? 'disabled title=Periodo_Cerrado' : '' }}>
                                                            <option value="">--</option>
                                                            <option value="G" {{ $currentVal === 'G' ? 'selected' : '' }}>G</option>
                                                            <option value="W" {{ $currentVal === 'W' ? 'selected' : '' }}>W</option>
                                                            <option value="NI" {{ $currentVal === 'NI' ? 'selected' : '' }}>NI</option>
                                                        </select>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Days Absent y Botones de Guardado -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <h5 class="font-weight-bold mb-2 text-dark">
                            <i class="fas fa-calendar-times text-warning mr-1"></i> Days Absent (Faltas por Trimestre)
                        </h5>
                        <div class="row">
                            @foreach([1, 2, 3] as $tNum)
                                @php
                                    $canEditTrim = ($periodosControl[$tNum] ?? false) || $canEditAnyPeriod;
                                    $daysVal = old("days_absent.{$tNum}", $preescolarData['days_absent'][$tNum] ?? '');
                                @endphp
                                <div class="col-4">
                                    <label class="small font-weight-bold mb-1">T{{ $tNum }}</label>
                                    <input type="number"
                                           name="days_absent[{{ $tNum }}]"
                                           class="form-control form-control-sm text-center font-weight-bold"
                                           min="0"
                                           max="365"
                                           step="1"
                                           placeholder="0"
                                           value="{{ $daysVal }}"
                                           {{ !$canEditTrim ? 'disabled title=Periodo_Cerrado' : '' }}>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-7 text-md-right mt-3 mt-md-0">
                        <button type="submit" name="action" value="save" class="btn btn-success font-weight-bold px-4 py-2 mr-2 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Guardar Evaluación
                        </button>
                        @if($nextAlumno)
                            <button type="submit" name="action" value="save_and_next" class="btn btn-primary font-weight-bold px-4 py-2 shadow-sm">
                                <i class="fas fa-forward mr-1"></i> Guardar y Siguiente Alumno
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('css')
<style>
    .skill-select {
        min-width: 62px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .skill-select.val-G {
        background-color: #d4edda !important;
        color: #155724 !important;
        border-color: #28a745 !important;
    }
    .skill-select.val-W {
        background-color: #fff3cd !important;
        color: #856404 !important;
        border-color: #ffc107 !important;
    }
    .skill-select.val-NI {
        background-color: #f8d7da !important;
        color: #721c24 !important;
        border-color: #dc3545 !important;
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        function updateSelectColor($el) {
            var val = $el.val();
            $el.removeClass('val-G val-W val-NI');
            if (val === 'G' || val === 'W' || val === 'NI') {
                $el.addClass('val-' + val);
            }
        }

        $('.skill-select').each(function() {
            updateSelectColor($(this));
        }).on('change', function() {
            updateSelectColor($(this));
        });

        $('#quick-student-switcher').on('change', function() {
            var url = $(this).val();
            if (url) {
                window.location.href = url;
            }
        });
    });
</script>
@stop
