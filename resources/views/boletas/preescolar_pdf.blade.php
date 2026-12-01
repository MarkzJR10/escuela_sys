<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Card - {{ $data['grade_title'] }} - {{ $alumno->matricula }}</title>
    <style>
        @page {
            size: letter landscape;
            margin: 8mm 8mm 7mm 8mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #111;
            margin: 0;
            padding: 0;
            line-height: 1.25;
        }
        table {
            border-collapse: collapse;
        }
        .header-layout {
            width: 100%;
            margin-bottom: 6px;
        }
        .header-layout td {
            vertical-align: top;
        }
        .school-year-title {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 3px;
            letter-spacing: 0.4px;
        }
        .student-info-table {
            width: 100%;
            border: 1.2px solid #222;
        }
        .student-info-table td {
            border: 1px solid #444;
            padding: 3px 5px;
            font-size: 8.5px;
        }
        .info-label {
            font-weight: bold;
            background-color: #f4f4f4;
            white-space: nowrap;
        }
        .logo-cell {
            text-align: right;
            vertical-align: middle !important;
            padding-left: 10px;
        }
        .logo-cell img {
            max-height: 52px;
            max-width: 240px;
        }

        /* 3 columnas principales idénticas al formato oficial Baby Kinder */
        .main-grid {
            width: 100%;
            table-layout: fixed;
        }
        .main-grid > tbody > tr > td {
            vertical-align: top;
            padding: 0 4px;
        }
        .main-grid > tbody > tr > td:first-child {
            padding-left: 0;
        }
        .main-grid > tbody > tr > td:last-child {
            padding-right: 0;
        }

        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 4px 0 2px 0;
            letter-spacing: 0.3px;
            border-bottom: 1.5px solid #222;
            padding-bottom: 1px;
        }

        /* Tabla de lista (Oral Skills top 5, Listening Skills 4) */
        .list-table {
            width: 100%;
            border: 1.2px solid #222;
            margin-bottom: 4px;
        }
        .list-table th,
        .list-table td {
            border: 1px solid #444;
            padding: 3px 4px;
            font-size: 8.5px;
        }
        .list-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            font-size: 7.8px;
        }
        .grade-cell {
            width: 24px;
            text-align: center;
            font-weight: bold;
            font-size: 9.5px;
        }

        /* Tarjetas con 3 recuadros (T1, T2, T3) */
        .cards-table {
            width: 100%;
            border: none;
            margin-bottom: 6px;
            table-layout: fixed;
        }
        .cards-table td.skill-card {
            border: 1.1px solid #222;
            padding: 5px 4px 4px 4px;
            text-align: center;
            vertical-align: bottom;
            height: 76px;
        }
        .cards-table td.skill-card-tall {
            height: 82px;
        }
        .cards-table td.empty-card {
            border: none;
            background: transparent;
        }
        .skill-boxes {
            margin: 0 auto 4px auto;
        }
        .skill-boxes td {
            width: 21px;
            height: 19px;
            border: 1.1px solid #222;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            font-size: 9.5px;
            padding: 0;
        }
        .skill-boxes-header td {
            border: none;
            height: 10px;
            font-size: 6.8px;
            color: #555;
            font-weight: bold;
            text-align: center;
            padding-bottom: 1px;
        }
        .skill-boxes td.spacer {
            border: none;
            width: 3px;
            background: transparent;
        }
        .skill-label {
            font-size: 8px;
            line-height: 1.18;
            color: #111;
            min-height: 22px;
        }

        /* Colores suaves para G / W / NI */
        .val-G { color: #155724; background-color: #edf7ed; }
        .val-W { color: #7c5600; background-color: #fff9e6; }
        .val-NI { color: #8b1a24; background-color: #fdeeee; }

        /* Sección inferior del centro: Days Absent + Evaluation Key */
        .bottom-meta {
            width: 100%;
            margin-top: 8px;
        }
        .bottom-meta td {
            vertical-align: top;
        }
        .absent-table {
            border: 1.2px solid #222;
        }
        .absent-table th {
            font-size: 8px;
            font-weight: bold;
            padding: 2px 5px;
            text-align: center;
            border: none;
        }
        .absent-table td {
            border: 1px solid #333;
            padding: 4px 6px;
            text-align: center;
            font-weight: bold;
            font-size: 9.5px;
            min-width: 22px;
        }
        .eval-key-box {
            padding-left: 10px;
            font-size: 8.3px;
            line-height: 1.35;
        }
        .eval-key-title {
            font-weight: bold;
            font-size: 8.8px;
            margin-bottom: 1px;
        }

        .footer {
            margin-top: 6px;
            padding-top: 3px;
            border-top: 1px solid #999;
            font-size: 7.2px;
            color: #333;
            line-height: 1.3;
        }
    </style>
</head>
<body>
    @php
        $sections = $data['sections'];
        $oral = $sections['oral_skills'] ?? ['items' => []];
        $oralList = array_values(array_filter($oral['items'], fn($i) => ($i['display'] ?? 'list') === 'list'));
        $oralCards = array_values(array_filter($oral['items'], fn($i) => ($i['display'] ?? 'list') === 'card'));
        $fine = $sections['fine_motor_skills']['items'] ?? [];
        $listening = $sections['listening_skills']['items'] ?? [];
        $social = $sections['social_emotional_skills']['items'] ?? [];
        $art = $sections['art_skills']['items'] ?? [];
        $gross = $sections['gross_motor_skills']['items'] ?? [];
        $days = $data['days_absent'] ?? [1 => '', 2 => '', 3 => ''];

        $valClass = function ($v) {
            return in_array($v, ['G', 'W', 'NI'], true) ? 'val-' . $v : '';
        };
    @endphp

    <!-- ENCABEZADO OFICIAL -->
    <table class="header-layout">
        <tr>
            <td style="width: 64%;">
                <div class="school-year-title">{{ $data['ciclo'] }} SCHOOL YEAR</div>
                <table class="student-info-table">
                    <tr>
                        <td class="info-label" style="width: 22%;">STUDENT'S NAME:</td>
                        <td style="width: 44%; font-weight: bold;">{{ $data['nombre_oficial'] }}</td>
                        <td class="info-label" style="width: 18%;">ID NUMBER:</td>
                        <td style="width: 16%; font-weight: bold; text-align: center;">{{ $alumno->matricula }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">HOMEROOM TEACHER:</td>
                        <td>{{ $data['maestro_oficial'] }}</td>
                        <td class="info-label" style="text-align: center;">{{ $data['grade_title'] }}</td>
                        <td style="text-align: center;">
                            <span style="font-weight: bold;">LIST NUMBER:</span> {{ $data['list_number'] }}
                        </td>
                    </tr>
                </table>
            </td>
            <td class="logo-cell" style="width: 36%;">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" alt="Colegio Iberoamericano de Cadereyta">
                @else
                    <div style="font-size: 13px; font-weight: bold;">COLEGIO IBEROAMERICANO DE CADEREYTA</div>
                @endif
            </td>
        </tr>
    </table>

    <!-- CUERPO PRINCIPAL EN 3 COLUMNAS -->
    <table class="main-grid">
        <tbody>
            <tr>
                <!-- COLUMNA IZQUIERDA: ORAL SKILLS + FINE MOTOR SKILLS -->
                <td style="width: 37%;">
                    <div class="section-title">ORAL SKILLS</div>
                    <table class="list-table" style="margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th style="text-align: left;">Skill</th>
                                <th style="width: 24px;">T1</th>
                                <th style="width: 24px;">T2</th>
                                <th style="width: 24px;">T3</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($oralList as $item)
                                <tr>
                                    <td>{{ $item['label'] }}</td>
                                    <td class="grade-cell {{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                    <td class="grade-cell {{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                    <td class="grade-cell {{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(count($oralCards) > 0)
                        <table class="cards-table" style="border-top: none;">
                            <tr>
                                @foreach($oralCards as $item)
                                    <td class="skill-card">
                                        <table class="skill-boxes">
                                            <tr class="skill-boxes-header">
                                                <td>T1</td><td class="spacer"></td><td>T2</td><td class="spacer"></td><td>T3</td>
                                            </tr>
                                            <tr>
                                                <td class="{{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                            </tr>
                                        </table>
                                        <div class="skill-label">{{ $item['label'] }}</div>
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    @endif

                    <div class="section-title" style="margin-top: 8px;">FINE MOTOR SKILLS</div>
                    <table class="cards-table">
                        @foreach(array_chunk($fine, 3) as $rowCards)
                            <tr>
                                @foreach($rowCards as $item)
                                    <td class="skill-card skill-card-tall">
                                        <table class="skill-boxes">
                                            <tr class="skill-boxes-header">
                                                <td>T1</td><td class="spacer"></td><td>T2</td><td class="spacer"></td><td>T3</td>
                                            </tr>
                                            <tr>
                                                <td class="{{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                            </tr>
                                        </table>
                                        <div class="skill-label">{{ $item['label'] }}</div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </table>
                </td>

                <!-- COLUMNA CENTRAL: LISTENING SKILLS + SOCIAL AND EMOTIONAL SKILLS + DAYS ABSENT + KEY -->
                <td style="width: 37%;">
                    <div class="section-title">LISTENING SKILLS</div>
                    <table class="list-table" style="margin-bottom: 10px;">
                        <thead>
                            <tr>
                                <th style="text-align: left;">Skill</th>
                                <th style="width: 24px;">T1</th>
                                <th style="width: 24px;">T2</th>
                                <th style="width: 24px;">T3</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listening as $item)
                                <tr>
                                    <td>{{ $item['label'] }}</td>
                                    <td class="grade-cell {{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                    <td class="grade-cell {{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                    <td class="grade-cell {{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="section-title" style="margin-top: 8px;">SOCIAL AND EMOTIONAL SKILLS</div>
                    <table class="cards-table">
                        @foreach(array_chunk($social, 3) as $rowCards)
                            <tr>
                                @foreach($rowCards as $item)
                                    <td class="skill-card skill-card-tall">
                                        <table class="skill-boxes">
                                            <tr class="skill-boxes-header">
                                                <td>T1</td><td class="spacer"></td><td>T2</td><td class="spacer"></td><td>T3</td>
                                            </tr>
                                            <tr>
                                                <td class="{{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                            </tr>
                                        </table>
                                        <div class="skill-label">{{ $item['label'] }}</div>
                                    </td>
                                @endforeach
                                @for($pad = count($rowCards); $pad < 3; $pad++)
                                    <td class="empty-card"></td>
                                @endfor
                            </tr>
                        @endforeach
                    </table>

                    <!-- Days Absent y Evaluation Key -->
                    <table class="bottom-meta">
                        <tr>
                            <td style="width: 44%;">
                                <table class="absent-table" style="border: none;">
                                    <tr>
                                        <th></th>
                                        <th>T1</th>
                                        <th>T2</th>
                                        <th>T3</th>
                                    </tr>
                                    <tr>
                                        <td style="background-color: #f4f4f4; white-space: nowrap;">Days Absent</td>
                                        <td>{{ $days[1] !== '' ? $days[1] : '' }}</td>
                                        <td>{{ $days[2] !== '' ? $days[2] : '' }}</td>
                                        <td>{{ $days[3] !== '' ? $days[3] : '' }}</td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 56%;">
                                <div class="eval-key-box">
                                    <div class="eval-key-title">EVALUATION KEY:</div>
                                    <div><strong>G</strong> = GOOD PROGRESS</div>
                                    <div><strong>W</strong> = WORKING ON SKILL</div>
                                    <div><strong>NI</strong> = NEEDS IMPROVEMENT</div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>

                <!-- COLUMNA DERECHA: ART SKILLS + GROSS MOTOR SKILLS -->
                <td style="width: 26%;">
                    <div class="section-title">ART SKILLS</div>
                    <table class="cards-table" style="margin-bottom: 10px;">
                        <tr>
                            @foreach($art as $item)
                                <td class="skill-card skill-card-tall">
                                    <table class="skill-boxes">
                                        <tr class="skill-boxes-header">
                                            <td>T1</td><td class="spacer"></td><td>T2</td><td class="spacer"></td><td>T3</td>
                                        </tr>
                                        <tr>
                                            <td class="{{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td class="{{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td class="{{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                        </tr>
                                    </table>
                                    <div class="skill-label">{{ $item['label'] }}</div>
                                </td>
                            @endforeach
                        </tr>
                    </table>

                    <div class="section-title" style="margin-top: 10px;">GROSS MOTOR SKILLS</div>
                    <table class="cards-table">
                        @if(count($gross) >= 2)
                            <tr>
                                @for($i = 0; $i < 2; $i++)
                                    @php $item = $gross[$i]; @endphp
                                    <td class="skill-card skill-card-tall">
                                        <table class="skill-boxes">
                                            <tr class="skill-boxes-header">
                                                <td>T1</td><td class="spacer"></td><td>T2</td><td class="spacer"></td><td>T3</td>
                                            </tr>
                                            <tr>
                                                <td class="{{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td class="{{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                            </tr>
                                        </table>
                                        <div class="skill-label">{{ $item['label'] }}</div>
                                    </td>
                                @endfor
                            </tr>
                        @endif
                        @if(isset($gross[2]))
                            @php $item = $gross[2]; @endphp
                            <tr>
                                <td class="empty-card"></td>
                                <td class="skill-card skill-card-tall">
                                    <table class="skill-boxes">
                                        <tr class="skill-boxes-header">
                                            <td>T1</td><td class="spacer"></td><td>T2</td><td class="spacer"></td><td>T3</td>
                                        </tr>
                                        <tr>
                                            <td class="{{ $valClass($item['t1']) }}">{{ $item['t1'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td class="{{ $valClass($item['t2']) }}">{{ $item['t2'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td class="{{ $valClass($item['t3']) }}">{{ $item['t3'] ?? '' }}</td>
                                        </tr>
                                    </table>
                                    <div class="skill-label">{{ $item['label'] }}</div>
                                </td>
                            </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- PIE DE PÁGINA OFICIAL -->
    <div class="footer">
        <strong>INCORPORADO A LA SECRETARÍA DE EDUCACIÓN DEL ESTADO DE NUEVO LEÓN.</strong><br>
        CAMINO A SANTA FE # 1901. COL. ARBOLEDAS. CADEREYTA JIMÉNEZ, N.L.<br>
        Tels. 8282847121 / 8282847122 &nbsp;&nbsp; E-MAIL: escolar@iberoamericanodecadereyta.edu.mx
    </div>
</body>
</html>
