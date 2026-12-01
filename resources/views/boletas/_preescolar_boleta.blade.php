{{-- Vista de solo lectura (no editable) para Boleta de Preescolar (Baby Kinder) --}}
@php
    $evalKey = $preescolarData['evaluation_key'] ?? \App\Services\PreescolarBoletaService::EVALUATION_KEY;
    $days = $preescolarData['days_absent'] ?? [1 => '', 2 => '', 3 => ''];
@endphp

<!-- Encabezado oficial -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col-md-7 text-center text-md-left">
                <h4 class="font-weight-bold mb-0 text-dark">{{ $preescolarData['grade_title'] }}</h4>
                <div class="text-muted font-weight-bold">{{ $preescolarData['ciclo'] }} SCHOOL YEAR</div>
            </div>
            <div class="col-md-5 text-center text-md-right mt-2 mt-md-0">
                <img src="{{ asset('img/logoh.jpeg') }}" alt="Colegio Iberoamericano de Cadereyta" style="max-height: 60px; max-width: 100%;">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0" style="font-size: 0.92rem;">
                <tbody>
                    <tr>
                        <th class="bg-light" style="width: 19%;">STUDENT'S NAME:</th>
                        <td class="font-weight-bold" style="width: 46%;">{{ $preescolarData['nombre_oficial'] }}</td>
                        <th class="bg-light" style="width: 15%;">ID NUMBER:</th>
                        <td colspan="3" style="width: 20%;"><code>{{ $alumno->matricula }}</code></td>
                    </tr>
                    <tr>
                        <th class="bg-light">HOMEROOM TEACHER:</th>
                        <td>{{ $preescolarData['maestro_oficial'] }}</td>
                        <th class="bg-light">GRADE:</th>
                        <td class="text-center font-weight-bold">{{ $preescolarData['grade_title'] }}</td>
                        <th class="bg-light">LIST NUMBER:</th>
                        <td class="text-center font-weight-bold">{{ $preescolarData['list_number'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Secciones de Habilidades (Solo Lectura) -->
<div class="row">
    @foreach($preescolarData['sections'] as $section)
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-2">
                    <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 1rem;">
                        <i class="{{ $section['icon'] ?? 'fas fa-star' }} text-primary mr-2"></i>
                        {{ $section['title'] }}
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0" style="font-size: 0.9rem;">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th class="text-left pl-3">Skill</th>
                                    <th style="width: 58px;">T1</th>
                                    <th style="width: 58px;">T2</th>
                                    <th style="width: 58px;">T3</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($section['items'] as $item)
                                    <tr>
                                        <td class="align-middle pl-3">{{ $item['label'] }}</td>
                                        @foreach(['t1', 't2', 't3'] as $tKey)
                                            @php
                                                $code = $item[$tKey] ?? null;
                                                $meta = ($code && isset($evalKey[$code])) ? $evalKey[$code] : null;
                                            @endphp
                                            <td class="text-center align-middle">
                                                @if($meta)
                                                    <span class="badge {{ $meta['badge_class'] }} px-2 py-1" style="font-size: 0.88rem; min-width: 30px;" title="{{ $meta['label'] }}">
                                                        {{ $meta['code'] }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">&mdash;</span>
                                                @endif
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

<!-- Days Absent & Evaluation Key -->
<div class="row">
    <div class="col-md-5 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-2">
                <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 0.98rem;">
                    <i class="fas fa-calendar-times text-warning mr-2"></i> Days Absent
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>T1</th>
                            <th>T2</th>
                            <th>T3</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-weight-bold py-2" style="font-size: 1.05rem;">{{ $days[1] !== '' ? $days[1] : '-' }}</td>
                            <td class="font-weight-bold py-2" style="font-size: 1.05rem;">{{ $days[2] !== '' ? $days[2] : '-' }}</td>
                            <td class="font-weight-bold py-2" style="font-size: 1.05rem;">{{ $days[3] !== '' ? $days[3] : '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-2">
                <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 0.98rem;">
                    <i class="fas fa-key text-info mr-2"></i> EVALUATION KEY
                </h3>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    @foreach($evalKey as $itemKey)
                        <div class="col-sm-4 py-1">
                            <span class="badge {{ $itemKey['badge_class'] }} px-2 py-1 mr-1" style="font-size: 0.9rem;">{{ $itemKey['code'] }}</span>
                            <strong style="font-size: 0.85rem;">= {{ $itemKey['label'] }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pie de Página Oficial -->
<div class="card shadow-sm mb-4">
    <div class="card-body py-2" style="font-size: 0.82rem;">
        <div class="text-muted text-center">
            <strong>INCORPORADO A LA SECRETARÍA DE EDUCACIÓN DEL ESTADO DE NUEVO LEÓN.</strong><br>
            CAMINO A SANTA FE # 1901. COL. ARBOLEDAS. CADEREYTA JIMÉNEZ, N.L.<br>
            Tels. 8282847121 / 8282847122 &nbsp;|&nbsp; E-MAIL: escolar@iberoamericanodecadereyta.edu.mx
        </div>
    </div>
</div>
