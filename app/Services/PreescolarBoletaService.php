<?php

namespace App\Services;

use App\Models\Alumno;
use App\Models\Configuracion;
use App\Models\EvaluacionPreescolar;
use Barryvdh\DomPDF\Facade\Pdf;

class PreescolarBoletaService
{
    /**
     * Grados de preescolar que actualmente utilizan el sistema propio de evaluación por rubros.
     * Se irán agregando N, K, P conforme se incorporen sus formatos.
     */
    public const SUPPORTED_GRADES = ['BK'];

    /**
     * Escala oficial de evaluación para preescolar.
     */
    public const EVALUATION_KEY = [
        'G' => [
            'code' => 'G',
            'label' => 'GOOD PROGRESS',
            'label_es' => 'Buen progreso',
            'badge_class' => 'badge-success',
            'color' => '#1e7e34',
            'bg' => '#e8f5e9',
        ],
        'W' => [
            'code' => 'W',
            'label' => 'WORKING ON SKILL',
            'label_es' => 'Trabajando en la habilidad',
            'badge_class' => 'badge-warning',
            'color' => '#856404',
            'bg' => '#fff8e1',
        ],
        'NI' => [
            'code' => 'NI',
            'label' => 'NEEDS IMPROVEMENT',
            'label_es' => 'Necesita mejorar',
            'badge_class' => 'badge-danger',
            'color' => '#a71d2a',
            'bg' => '#fdecea',
        ],
    ];

    /**
     * Normaliza el código de grado (ej. 'bk', 'Baby Kinder' -> 'BK').
     */
    public static function normalizeGrade(?string $grado): string
    {
        $clean = mb_strtoupper(trim((string) $grado), 'UTF-8');
        if (in_array($clean, ['BK', 'BABY KINDER', 'BABYKINDER', 'BAMBINO'], true)) {
            return 'BK';
        }
        return $clean;
    }

    /**
     * Determina si un grado utiliza el formato propio de evaluación de preescolar.
     */
    public static function isSupportedGrade(?string $grado): bool
    {
        return in_array(self::normalizeGrade($grado), self::SUPPORTED_GRADES, true);
    }

    /**
     * Determina si un alumno pertenece a un grado con formato propio de preescolar.
     */
    public static function usesCustomRubric(?Alumno $alumno): bool
    {
        if (!$alumno || !$alumno->gradoGrupo) {
            return false;
        }
        return self::isSupportedGrade($alumno->gradoGrupo->grado);
    }

    /**
     * Devuelve el ciclo escolar actual configurado en el sistema.
     */
    public static function getCicloActual(): string
    {
        return Configuracion::get('ciclo_actual')
            ?: Configuracion::get('ciclo_escolar_actual', date('Y') . '-' . (date('Y') + 1));
    }

    /**
     * Devuelve los códigos válidos de evaluación (G, W, NI).
     */
    public static function getValidCodes(): array
    {
        return array_keys(self::EVALUATION_KEY);
    }

    /**
     * Devuelve la configuración oficial de secciones y rubros para un grado de preescolar.
     */
    public static function getGradeConfig(string $grado): ?array
    {
        $norm = self::normalizeGrade($grado);

        if ($norm === 'BK') {
            return [
                'grado_code' => 'BK',
                'grade_title' => 'BABY KINDER',
                'level_title' => 'PRESCHOOL',
                'evaluation_key' => self::EVALUATION_KEY,
                'sections' => [
                    [
                        'key' => 'oral_skills',
                        'title' => 'ORAL SKILLS',
                        'title_es' => 'Habilidades Orales',
                        'column' => 'left',
                        'layout' => 'mixed_oral', // 5 en tabla + 3 tarjetas inferiores
                        'icon' => 'fas fa-comments',
                        'items' => [
                            ['key' => 'oral_speak_clearly', 'label' => 'I speak clearly.', 'display' => 'list'],
                            ['key' => 'oral_communicate_sentences', 'label' => 'I communicate in sentences.', 'display' => 'list'],
                            ['key' => 'oral_answer_questions', 'label' => 'I can answer some questions.', 'display' => 'list'],
                            ['key' => 'oral_wait_turn', 'label' => 'I wait for my turn when speaking in a group.', 'display' => 'list'],
                            ['key' => 'oral_communicate_thoughts', 'label' => 'I can use language to communicate my thoughts and ideas.', 'display' => 'list'],
                            ['key' => 'oral_count_numbers', 'label' => 'I count numbers in order.', 'display' => 'card'],
                            ['key' => 'oral_know_colors', 'label' => 'I know some colors.', 'display' => 'card'],
                            ['key' => 'oral_know_shapes', 'label' => 'I know some shapes.', 'display' => 'card'],
                        ],
                    ],
                    [
                        'key' => 'fine_motor_skills',
                        'title' => 'FINE MOTOR SKILLS',
                        'title_es' => 'Motricidad Fina',
                        'column' => 'left',
                        'layout' => 'grid_3',
                        'icon' => 'fas fa-hand-paper',
                        'items' => [
                            ['key' => 'fine_color_crayons', 'label' => 'I color properly with crayons.', 'display' => 'card'],
                            ['key' => 'fine_use_scissors', 'label' => 'I use scissors correctly.', 'display' => 'card'],
                            ['key' => 'fine_handle_watercolors', 'label' => 'I handle watercolors without staining me.', 'display' => 'card'],
                            ['key' => 'fine_put_puzzle', 'label' => 'I put together a puzzle.', 'display' => 'card'],
                            ['key' => 'fine_figures_playdough', 'label' => 'I make figures with playdough.', 'display' => 'card'],
                            ['key' => 'fine_work_glue', 'label' => 'I do work properly with glue.', 'display' => 'card'],
                        ],
                    ],
                    [
                        'key' => 'listening_skills',
                        'title' => 'LISTENING SKILLS',
                        'title_es' => 'Habilidades Auditivas / Escucha',
                        'column' => 'middle',
                        'layout' => 'list',
                        'icon' => 'fas fa-headphones',
                        'items' => [
                            ['key' => 'listening_quietly_stories', 'label' => 'I listen quietly to stories.', 'display' => 'list'],
                            ['key' => 'listening_recall_details', 'label' => 'I respond to a story by recalling specific details.', 'display' => 'list'],
                            ['key' => 'listening_attention_span', 'label' => 'My attention span is lengthening.', 'display' => 'list'],
                            ['key' => 'listening_follow_directions', 'label' => 'I can follow directions.', 'display' => 'list'],
                        ],
                    ],
                    [
                        'key' => 'social_emotional_skills',
                        'title' => 'SOCIAL AND EMOTIONAL SKILLS',
                        'title_es' => 'Habilidades Socioemocionales',
                        'column' => 'middle',
                        'layout' => 'grid_3',
                        'icon' => 'fas fa-heart',
                        'items' => [
                            ['key' => 'social_respect_concern', 'label' => 'I respect and show concern for people.', 'display' => 'card'],
                            ['key' => 'social_accept_authority', 'label' => "I accept and respond to my teacher's authority.", 'display' => 'card'],
                            ['key' => 'social_play_share', 'label' => 'I play and share with other children.', 'display' => 'card'],
                            ['key' => 'social_happy_cheerful', 'label' => 'I am happy and cheerful in school.', 'display' => 'card'],
                            ['key' => 'social_good_self_image', 'label' => 'I have a good self-image.', 'display' => 'card'],
                        ],
                    ],
                    [
                        'key' => 'art_skills',
                        'title' => 'ART SKILLS',
                        'title_es' => 'Habilidades Artísticas',
                        'column' => 'right',
                        'layout' => 'grid_2',
                        'icon' => 'fas fa-palette',
                        'items' => [
                            ['key' => 'art_musical_activities', 'label' => 'I enjoy doing musical activities.', 'display' => 'card'],
                            ['key' => 'art_good_self_image', 'label' => 'I have a good self-image.', 'display' => 'card'],
                        ],
                    ],
                    [
                        'key' => 'gross_motor_skills',
                        'title' => 'GROSS MOTOR SKILLS',
                        'title_es' => 'Motricidad Gruesa',
                        'column' => 'right',
                        'layout' => 'grid_2',
                        'icon' => 'fas fa-running',
                        'items' => [
                            ['key' => 'gross_jump_in_place', 'label' => 'I jump in place.', 'display' => 'card'],
                            ['key' => 'gross_throw_kick_ball', 'label' => 'I throw and kick a ball forward.', 'display' => 'card'],
                            ['key' => 'gross_balance_one_foot', 'label' => 'I balance on one foot.', 'display' => 'card'],
                        ],
                    ],
                ],
            ];
        }

        return null;
    }

    /**
     * Devuelve la lista plana de todas las claves de rubros de un grado.
     */
    public static function getAllRubroKeys(string $grado): array
    {
        $config = self::getGradeConfig($grado);
        if (!$config) {
            return [];
        }
        $keys = [];
        foreach ($config['sections'] as $section) {
            foreach ($section['items'] as $item) {
                $keys[] = $item['key'];
            }
        }
        return $keys;
    }

    /**
     * Construye todos los datos consolidados de evaluación preescolar para un alumno.
     */
    public static function buildData(Alumno $alumno, ?string $ciclo = null): array
    {
        $alumno->loadMissing(['gradoGrupo.maestro']);
        $gradoRaw = $alumno->gradoGrupo ? $alumno->gradoGrupo->grado : 'BK';
        $gradoCode = self::normalizeGrade($gradoRaw);
        $grupoActual = $alumno->gradoGrupo ? $alumno->gradoGrupo->grupo : 'A';
        $cicloActual = $ciclo ?: self::getCicloActual();
        $config = self::getGradeConfig($gradoCode);

        // Número de lista: priorizar numero_lista guardado en el alumno, si no posición alfabética
        $listNumber = $alumno->numero_lista;
        if (empty($listNumber) && $alumno->grado_grupo_id) {
            $companeros = Alumno::where('grado_grupo_id', $alumno->grado_grupo_id)
                ->where('activo', true)
                ->orderByRaw('COALESCE(numero_lista, 999999) ASC')
                ->orderBy('apellido_paterno')
                ->orderBy('apellido_materno')
                ->orderBy('nombre')
                ->pluck('id')
                ->values();
            $pos = $companeros->search($alumno->id);
            $listNumber = $pos !== false ? ($pos + 1) : 1;
        }
        $listNumber = $listNumber ?: 1;

        // Nombre oficial del maestro titular
        $maestroObj = $alumno->gradoGrupo ? $alumno->gradoGrupo->maestro : null;
        $maestroOficial = 'SIN ASIGNAR';
        if ($maestroObj) {
            $nombreMaestro = mb_strtoupper(trim($maestroObj->nombre_completo), 'UTF-8');
            if ($maestroObj->genero === 'F' && !str_starts_with($nombreMaestro, 'MISS ')) {
                $maestroOficial = 'MISS ' . $nombreMaestro;
            } else {
                $maestroOficial = $nombreMaestro;
            }
        }

        // Nombre oficial del alumno: APELLIDO_PATERNO APELLIDO_MATERNO NOMBRE
        $nombreOficial = mb_strtoupper(trim("{$alumno->apellido_paterno} {$alumno->apellido_materno} {$alumno->nombre}"), 'UTF-8');

        // Cargar evaluaciones guardadas para este alumno y ciclo
        $registros = EvaluacionPreescolar::where('alumno_id', $alumno->id)
            ->where('ciclo', $cicloActual)
            ->get();

        $valuesMap = []; // [rubro_key][trimestre] => valor
        $lastUpdated = null;
        foreach ($registros as $reg) {
            $valuesMap[$reg->rubro_key][(int) $reg->trimestre] = $reg->valor;
            if (!$lastUpdated || ($reg->updated_at && $reg->updated_at->gt($lastUpdated))) {
                $lastUpdated = $reg->updated_at;
            }
        }

        // Armar secciones con valores por trimestre
        $sections = [];
        $totalItems = 0;
        $filledCounts = [1 => 0, 2 => 0, 3 => 0];

        if ($config) {
            foreach ($config['sections'] as $sec) {
                $items = [];
                foreach ($sec['items'] as $item) {
                    $key = $item['key'];
                    $totalItems++;
                    $t1 = $valuesMap[$key][1] ?? null;
                    $t2 = $valuesMap[$key][2] ?? null;
                    $t3 = $valuesMap[$key][3] ?? null;
                    if (!empty($t1)) $filledCounts[1]++;
                    if (!empty($t2)) $filledCounts[2]++;
                    if (!empty($t3)) $filledCounts[3]++;

                    $items[] = array_merge($item, [
                        't1' => $t1,
                        't2' => $t2,
                        't3' => $t3,
                    ]);
                }
                $sections[$sec['key']] = array_merge($sec, ['items' => $items]);
            }
        }

        // Días de inasistencia (Days Absent)
        $daysAbsent = [
            1 => isset($valuesMap['days_absent'][1]) && $valuesMap['days_absent'][1] !== '' ? (string) intval($valuesMap['days_absent'][1]) : '',
            2 => isset($valuesMap['days_absent'][2]) && $valuesMap['days_absent'][2] !== '' ? (string) intval($valuesMap['days_absent'][2]) : '',
            3 => isset($valuesMap['days_absent'][3]) && $valuesMap['days_absent'][3] !== '' ? (string) intval($valuesMap['days_absent'][3]) : '',
        ];

        return [
            'alumno' => $alumno,
            'nombre_oficial' => $nombreOficial,
            'maestro_oficial' => $maestroOficial,
            'grado_code' => $gradoCode,
            'grupo' => $grupoActual,
            'grade_title' => $config['grade_title'] ?? 'PRESCHOOL',
            'level_title' => $config['level_title'] ?? 'PRESCHOOL',
            'list_number' => $listNumber,
            'ciclo' => $cicloActual,
            'sections' => $sections,
            'days_absent' => $daysAbsent,
            'evaluation_key' => $config['evaluation_key'] ?? self::EVALUATION_KEY,
            'total_items' => $totalItems,
            'filled_counts' => $filledCounts,
            'last_updated' => $lastUpdated,
        ];
    }

    /**
     * Obtiene resumen de avance de captura para un listado de alumnos de un grupo de preescolar.
     */
    public static function getGroupProgressSummary($alumnos, string $grado, ?string $ciclo = null): array
    {
        $cicloActual = $ciclo ?: self::getCicloActual();
        $rubroKeys = self::getAllRubroKeys($grado);
        $totalItems = count($rubroKeys);
        $alumnoIds = collect($alumnos)->pluck('id')->all();

        $registros = EvaluacionPreescolar::whereIn('alumno_id', $alumnoIds)
            ->where('ciclo', $cicloActual)
            ->get()
            ->groupBy('alumno_id');

        $summary = [];
        foreach ($alumnoIds as $aid) {
            $regs = $registros->get($aid, collect());
            $counts = [1 => 0, 2 => 0, 3 => 0];
            $days = [1 => '-', 2 => '-', 3 => '-'];
            $ultima = null;

            foreach ($regs as $r) {
                $t = (int) $r->trimestre;
                if ($r->rubro_key === 'days_absent') {
                    if ($r->valor !== null && $r->valor !== '') {
                        $days[$t] = (string) intval($r->valor);
                    }
                } elseif (in_array($r->rubro_key, $rubroKeys, true) && !empty($r->valor)) {
                    if (isset($counts[$t])) {
                        $counts[$t]++;
                    }
                }
                if (!$ultima || ($r->updated_at && $r->updated_at->gt($ultima))) {
                    $ultima = $r->updated_at;
                }
            }

            $summary[$aid] = [
                'total' => $totalItems,
                'counts' => $counts,
                'days_absent' => $days,
                'ultima' => $ultima,
            ];
        }

        return $summary;
    }

    /**
     * Genera el PDF oficial de la boleta de Preescolar (Baby Kinder) en formato horizontal de 1 página.
     */
    public static function renderPdf(Alumno $alumno): string
    {
        $preescolarData = self::buildData($alumno);

        // Incrustar logotipo como base64 para garantizar compatibilidad con DomPDF en cualquier servidor
        $logoBase64 = null;
        $logoPath = public_path('img/logoh.jpeg');
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath));
        }

        // Incrustar ilustraciones del grado como base64 (solo para el PDF)
        $skillImages = [];
        $gradeFolder = strtolower($preescolarData['grado_code'] ?? 'bk');
        $imgDir = public_path('img/preescolar/' . $gradeFolder);
        if (is_dir($imgDir)) {
            foreach (glob($imgDir . '/*.png') as $filePath) {
                $key = pathinfo($filePath, PATHINFO_FILENAME);
                $skillImages[$key] = 'data:image/png;base64,' . base64_encode(file_get_contents($filePath));
            }
        }

        // Generar QR oficial de Preescolar idéntico al de BoletaPdfService
        $qrBase64 = null;
        $qrLibPath = app_path('Libraries/phpqrcode/qrlib.php');
        if (file_exists($qrLibPath)) {
            require_once $qrLibPath;
            $tempDir = storage_path('app/temp_qr');
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0775, true);
            }
            $matriculaClean = preg_replace('/[^A-Za-z0-9]/', '', (string) $alumno->matricula);
            $qrFile = $tempDir . '/qrcode_bk_' . $matriculaClean . '.png';
            $qrPreescolar = "COLEGIO IBEROAMERICANO DE CADEREYTA\nNIVEL:  PREESCOLAR\nINCORPORACIÓN: R.V.0.E.A-036/99-2000\nC.C.T.  19PJN0340H\t\tZONA ESCOLAR: 24\nSISTEMA:  ESTATAL\nUNIDAD REGIONAL: 8\nDIRECTORA GENERAL: MTRA. MARÍA GUADALUPE ROMERO TAMEZ\n";
            $qrContent = $preescolarData['nombre_oficial'] . '-' . $alumno->matricula . '-' . $preescolarData['grado_code'] . '-' . $qrPreescolar;
            \QRcode::png($qrContent, $qrFile, QR_ECLEVEL_L, 5, 1);
            if (file_exists($qrFile)) {
                $qrBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($qrFile));
            }
        }

        $pdf = Pdf::loadView('boletas.preescolar_pdf', [
            'alumno' => $alumno,
            'data' => $preescolarData,
            'logoBase64' => $logoBase64,
            'skillImages' => $skillImages,
            'qrBase64' => $qrBase64,
        ])->setPaper('letter', 'landscape');

        return $pdf->output();
    }
}
