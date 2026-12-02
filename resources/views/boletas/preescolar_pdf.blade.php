<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Card - {{ $data['grade_title'] }} - {{ $alumno->matricula }}</title>
    <style>
        @page {
            size: letter landscape;
            margin: 7mm 7mm 6mm 7mm;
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
            line-height: 1.2;
        }
        table {
            border-collapse: collapse;
        }

        /* ================= ENCABEZADO ================= */
        .header-layout {
            width: 100%;
            margin-bottom: 8px;
        }
        .header-layout td {
            vertical-align: top;
        }
        .school-year-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 3px;
            letter-spacing: 0.3px;
        }
        .student-info-table {
            width: 100%;
            border: 1.2px solid #222;
        }
        .student-info-table td {
            border: 0.9px solid #333;
            padding: 3px 5px;
            font-size: 8.5px;
        }
        .info-label {
            font-weight: bold;
            white-space: nowrap;
        }
        .logo-cell {
            text-align: right;
            vertical-align: middle !important;
            padding-left: 12px;
        }
        .logo-cell img {
            width: 310px;
            height: auto;
        }

        /* ================= 3 COLUMNAS PRINCIPALES ================= */
        .main-grid {
            width: 100%;
            table-layout: fixed;
        }
        .main-grid > tbody > tr > td {
            vertical-align: top;
            padding: 0 6px;
        }
        .main-grid > tbody > tr > td:first-child {
            padding-left: 0;
        }
        .main-grid > tbody > tr > td:last-child {
            padding-right: 0;
        }

        .section-title {
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 3px 3px;
            letter-spacing: 0.2px;
        }

        /* ================= TABLAS DE LISTA CON ILUSTRACIÓN IZQUIERDA ================= */
        .list-table {
            width: 100%;
            border: 1.2px solid #222;
        }
        .list-table td {
            border: 0.9px solid #333;
            padding: 3px 4px;
            font-size: 8.6px;
            vertical-align: middle;
        }
        .list-img-cell {
            text-align: center;
            vertical-align: middle !important;
            padding: 3px !important;
            background-color: #fff;
        }
        .list-img-cell img {
            display: block;
            margin: 0 auto;
            max-width: 100%;
        }
        .grade-cell {
            width: 24px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            padding: 1px 0 !important;
        }

        /* ================= TARJETAS CON ILUSTRACIÓN + 3 RECUADROS + TEXTO ================= */
        .cards-table {
            width: 100%;
            border: none;
            table-layout: fixed;
        }
        .cards-table td.skill-card {
            border: 1.1px solid #222;
            padding: 4px 3px 4px 3px;
            text-align: center;
            vertical-align: bottom;
            background-color: #fff;
        }
        .cards-table td.empty-card {
            border: none;
            background: transparent;
        }
        .card-img-wrap {
            height: 68px;
            text-align: center;
            vertical-align: middle;
            margin-bottom: 4px;
        }
        .card-img-wrap img {
            max-height: 66px;
            max-width: 94%;
            display: inline-block;
            vertical-align: middle;
        }
        .card-img-wrap-sm {
            height: 62px;
            margin-bottom: 4px;
        }
        .card-img-wrap-sm img {
            max-height: 60px;
            max-width: 94%;
            display: inline-block;
            vertical-align: middle;
        }
        .skill-boxes {
            margin: 0 auto 4px auto;
        }
        .skill-boxes td {
            width: 23px;
            height: 21px;
            border: 1.1px solid #222;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            font-size: 11px;
            padding: 0;
        }
        .skill-boxes td.spacer {
            border: none;
            width: 4px;
            background: transparent;
        }
        .skill-label {
            font-size: 8.5px;
            line-height: 1.18;
            color: #111;
            min-height: 22px;
        }

        /* ================= DAYS ABSENT + EVALUATION KEY ================= */
        .bottom-meta {
            width: 100%;
            margin-top: 14px;
        }
        .bottom-meta td {
            vertical-align: top;
        }
        .absent-table th {
            font-size: 9px;
            font-weight: bold;
            padding: 0 5px 2px 5px;
            text-align: center;
            border: none;
        }
        .absent-table td {
            border: 1.1px solid #222;
            padding: 5px 6px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            min-width: 26px;
        }
        .absent-label {
            font-weight: normal !important;
            font-size: 9.5px !important;
            padding: 5px 8px !important;
            white-space: nowrap;
        }
        .eval-key-box {
            padding-left: 7px;
            padding-top: 4px;
            font-size: 8px;
            line-height: 1.38;
            font-weight: bold;
            white-space: nowrap;
        }

        /* ================= QR CODE OFICIAL (EN EL ESPACIO INFERIOR DERECHO) ================= */
        .qr-overlay {
            position: fixed;
            left: 184mm;
            top: 106mm;
            width: 42mm;
            height: 42mm;
            text-align: center;
        }
        .qr-overlay img {
            width: 41mm;
            height: 41mm;
        }

        /* ================= PIE DE PÁGINA OFICIAL ================= */
        .footer {
            margin-top: 10px;
            font-size: 7.5px;
            color: #111;
            line-height: 1.32;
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
        $imgs = $skillImages ?? [];
    @endphp

    <!-- ================= ENCABEZADO OFICIAL ================= -->
    <table class="header-layout">
        <tr>
            <td style="width: 56%;">
                <div class="school-year-title">{{ $data['ciclo'] }} SCHOOL YEAR</div>
                <table class="student-info-table">
                    <tr>
                        <td class="info-label" style="width: 24%;">STUDENT'S NAME:</td>
                        <td colspan="2" style="width: 46%;">{{ $data['nombre_oficial'] }}</td>
                        <td class="info-label" style="width: 17%;">ID NUMBER:</td>
                        <td style="width: 13%; font-weight: bold; text-align: center;">{{ $alumno->matricula }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">HOMEROOM TEACHER:</td>
                        <td style="width: 34%;">{{ $data['maestro_oficial'] }}</td>
                        <td style="width: 12%; text-align: center; font-size: 7.2px; white-space: nowrap;">{{ $data['grade_title'] }}</td>
                        <td class="info-label" style="white-space: nowrap;">LIST NUMBER:</td>
                        <td style="font-weight: bold; text-align: center;">{{ $data['list_number'] }}</td>
                    </tr>
                </table>
            </td>
            <td class="logo-cell" style="width: 44%;">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" alt="Colegio Iberoamericano de Cadereyta">
                @else
                    <div style="font-size: 13px; font-weight: bold;">COLEGIO IBEROAMERICANO DE CADEREYTA</div>
                @endif
            </td>
        </tr>
    </table>

    <!-- ================= CUERPO EN 3 COLUMNAS (ACOMODO EXACTO BABY KINDER) ================= -->
    <table class="main-grid">
        <tbody>
            <tr>
                <!-- ========== COLUMNA IZQUIERDA: ORAL SKILLS + FINE MOTOR SKILLS ========== -->
                <td style="width: 37%;">
                    <div class="section-title">ORAL SKILLS</div>
                    <table class="list-table" style="border-bottom: none;">
                        <tbody>
                            @foreach($oralList as $idx => $item)
                                <tr>
                                    @if($idx === 0)
                                        <td rowspan="{{ count($oralList) }}" class="list-img-cell" style="width: 22%;">
                                            @if(!empty($imgs['oral_list']))
                                                <img src="{{ $imgs['oral_list'] }}" style="max-height: 76px;">
                                            @endif
                                        </td>
                                    @endif
                                    <td>{{ $item['label'] }}</td>
                                    <td class="grade-cell">{{ $item['t1'] ?? '' }}</td>
                                    <td class="grade-cell">{{ $item['t2'] ?? '' }}</td>
                                    <td class="grade-cell">{{ $item['t3'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(count($oralCards) > 0)
                        <table class="cards-table">
                            <tr>
                                @foreach($oralCards as $item)
                                    <td class="skill-card" style="height: 124px;">
                                        <div class="card-img-wrap-sm">
                                            @if(!empty($imgs[$item['key']]))
                                                <img src="{{ $imgs[$item['key']] }}">
                                            @endif
                                        </div>
                                        <table class="skill-boxes">
                                            <tr>
                                                <td>{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t3'] ?? '' }}</td>
                                            </tr>
                                        </table>
                                        <div class="skill-label">{{ $item['label'] }}</div>
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    @endif

                    <div class="section-title" style="margin-top: 12px;">FINE MOTOR SKILLS</div>
                    <table class="cards-table">
                        @foreach(array_chunk($fine, 3) as $rowCards)
                            <tr>
                                @foreach($rowCards as $item)
                                    <td class="skill-card" style="height: 132px;">
                                        <div class="card-img-wrap">
                                            @if(!empty($imgs[$item['key']]))
                                                <img src="{{ $imgs[$item['key']] }}">
                                            @endif
                                        </div>
                                        <table class="skill-boxes">
                                            <tr>
                                                <td>{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t3'] ?? '' }}</td>
                                            </tr>
                                        </table>
                                        <div class="skill-label">{{ $item['label'] }}</div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </table>
                </td>

                <!-- ========== COLUMNA CENTRAL: LISTENING SKILLS + SOCIAL & EMOTIONAL + DAYS ABSENT + KEY ========== -->
                <td style="width: 37%;">
                    <div class="section-title" style="margin-top: 16px;">LISTENING SKILLS</div>
                    <table class="list-table">
                        <tbody>
                            @foreach($listening as $idx => $item)
                                <tr>
                                    @if($idx === 0)
                                        <td rowspan="{{ count($listening) }}" class="list-img-cell" style="width: 21%;">
                                            @if(!empty($imgs['listening_list']))
                                                <img src="{{ $imgs['listening_list'] }}" style="max-height: 82px;">
                                            @endif
                                        </td>
                                    @endif
                                    <td>{{ $item['label'] }}</td>
                                    <td class="grade-cell">{{ $item['t1'] ?? '' }}</td>
                                    <td class="grade-cell">{{ $item['t2'] ?? '' }}</td>
                                    <td class="grade-cell">{{ $item['t3'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="section-title" style="margin-top: 24px;">SOCIAL AND EMOTIONAL SKILLS</div>
                    <table class="cards-table">
                        @foreach(array_chunk($social, 3) as $rowCards)
                            <tr>
                                @foreach($rowCards as $item)
                                    <td class="skill-card" style="height: 134px;">
                                        <div class="card-img-wrap">
                                            @if(!empty($imgs[$item['key']]))
                                                <img src="{{ $imgs[$item['key']] }}">
                                            @endif
                                        </div>
                                        <table class="skill-boxes">
                                            <tr>
                                                <td>{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t3'] ?? '' }}</td>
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
                                <table class="absent-table">
                                    <tr>
                                        <th></th>
                                        <th>T1</th>
                                        <th>T2</th>
                                        <th>T3</th>
                                    </tr>
                                    <tr>
                                        <td class="absent-label">Days Absent</td>
                                        <td>{{ $days[1] !== '' ? $days[1] : '' }}</td>
                                        <td>{{ $days[2] !== '' ? $days[2] : '' }}</td>
                                        <td>{{ $days[3] !== '' ? $days[3] : '' }}</td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 56%;">
                                <div class="eval-key-box">
                                    <div>EVALUATION KEY:</div>
                                    <div>G = GOOD PROGRESS</div>
                                    <div>W = WORKING ON SKILL</div>
                                    <div>NI = NEEDS IMPROVEMENT</div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>

                <!-- ========== COLUMNA DERECHA: ART SKILLS + GROSS MOTOR SKILLS ========== -->
                <td style="width: 26%;">
                    <div class="section-title" style="margin-top: 6px; margin-left: 14px;">ART SKILLS</div>
                    <table class="cards-table">
                        <tr>
                            @foreach($art as $item)
                                <td class="skill-card" style="height: 112px;">
                                    <div class="card-img-wrap">
                                        @if(!empty($imgs[$item['key']]))
                                            <img src="{{ $imgs[$item['key']] }}">
                                        @endif
                                    </div>
                                    <table class="skill-boxes">
                                        <tr>
                                            <td>{{ $item['t1'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td>{{ $item['t2'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td>{{ $item['t3'] ?? '' }}</td>
                                        </tr>
                                    </table>
                                    <div class="skill-label">{{ $item['label'] }}</div>
                                </td>
                            @endforeach
                        </tr>
                    </table>

                    <div class="section-title" style="margin-top: 12px;">GROSS MOTOR SKILLS</div>
                    <table class="cards-table">
                        @if(count($gross) >= 2)
                            <tr>
                                @for($i = 0; $i < 2; $i++)
                                    @php $item = $gross[$i]; @endphp
                                    <td class="skill-card" style="height: 138px;">
                                        <div class="card-img-wrap">
                                            @if(!empty($imgs[$item['key']]))
                                                <img src="{{ $imgs[$item['key']] }}">
                                            @endif
                                        </div>
                                        <table class="skill-boxes">
                                            <tr>
                                                <td>{{ $item['t1'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t2'] ?? '' }}</td>
                                                <td class="spacer"></td>
                                                <td>{{ $item['t3'] ?? '' }}</td>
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
                                <td class="skill-card" style="height: 134px;">
                                    <div class="card-img-wrap">
                                        @if(!empty($imgs[$item['key']]))
                                            <img src="{{ $imgs[$item['key']] }}">
                                        @endif
                                    </div>
                                    <table class="skill-boxes">
                                        <tr>
                                            <td>{{ $item['t1'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td>{{ $item['t2'] ?? '' }}</td>
                                            <td class="spacer"></td>
                                            <td>{{ $item['t3'] ?? '' }}</td>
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

    <!-- ================= QR CODE OFICIAL ================= -->
    @if(!empty($qrBase64))
        <div class="qr-overlay">
            <img src="{{ $qrBase64 }}" alt="QR Code">
        </div>
    @endif

    <!-- ================= PIE DE PÁGINA OFICIAL ================= -->
    <div class="footer">
        INCORPORADO A LA SECRETARÍA DE EDUCACIÓN DEL ESTADO DE NUEVO LEÓN.<br>
        CAMINO A SANTA FE # 1901. COL. ARBOLEDAS. CADEREYTA JIMÉNEZ, N.L.<br>
        Tels. 8282847121 / 8282847122 &nbsp;&nbsp; E-MAIL: escolar@iberoamericanodecadereyta.edu.mx
    </div>
</body>
</html>
