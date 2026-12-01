<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\EvaluacionPreescolar;
use App\Models\GradoGrupo;
use App\Models\PeriodoControl;
use App\Models\Profesor;
use App\Services\PreescolarBoletaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EvaluacionPreescolarController extends Controller
{
    /**
     * Verifica si el usuario autenticado tiene permiso para capturar evaluaciones del alumno dado.
     */
    private function authorizeCapture(Alumno $alumno): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasAnyRole(['administrador', 'coordinador', 'profesor', 'maestro'])) {
            abort(403, 'No tienes permiso para capturar evaluaciones de preescolar.');
        }

        if ($user->hasAnyRole(['administrador', 'coordinador'])) {
            return;
        }

        $profesor = $user->profesor ?? Profesor::where('user_id', $user->id)->first();
        if (!$profesor) {
            $profesor = Profesor::syncFromUser($user);
        }

        if (!$profesor || !$alumno->gradoGrupo) {
            abort(403, 'No tienes asignado este grupo de preescolar.');
        }

        $gg = $alumno->gradoGrupo;
        $isHomeroom = (int) $gg->maestro_id === (int) $profesor->id;

        $hasMateriaInGroup = DB::table('maestro_materia')
            ->join('materias', 'maestro_materia.materia_id', '=', 'materias.id')
            ->where('maestro_materia.profesor_id', $profesor->id)
            ->where(function ($q) use ($gg) {
                $q->where('maestro_materia.grado_grupo_id', $gg->id)
                  ->orWhere('materias.grado', $gg->grado);
            })
            ->exists();

        if (!$isHomeroom && !$hasMateriaInGroup) {
            abort(403, 'No tienes permiso para capturar evaluaciones de este grupo.');
        }
    }

    /**
     * Formulario de captura de evaluación de preescolar (Baby Kinder: G, W, NI y Days Absent).
     */
    public function edit(Alumno $alumno)
    {
        $alumno->load(['gradoGrupo.maestro']);

        if (!PreescolarBoletaService::usesCustomRubric($alumno)) {
            return redirect()->route('calificaciones.index')
                ->with('error', 'Este alumno no pertenece a un grado con formato especial de evaluación preescolar.');
        }

        $this->authorizeCapture($alumno);

        $preescolarData = PreescolarBoletaService::buildData($alumno);
        $periodosControl = PeriodoControl::pluck('activo', 'trimestre')->toArray();
        $canEditAnyPeriod = Auth::user()->hasAnyRole(['administrador', 'coordinador']);

        // Listado de compañeros del mismo grupo para navegación rápida
        $companeros = Alumno::where('grado_grupo_id', $alumno->grado_grupo_id)
            ->where('activo', true)
            ->orderByRaw('COALESCE(numero_lista, 999999) ASC')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->orderBy('nombre')
            ->get();

        $currentIndex = $companeros->search(fn($item) => $item->id === $alumno->id);
        $prevAlumno = ($currentIndex !== false && $currentIndex > 0) ? $companeros[$currentIndex - 1] : null;
        $nextAlumno = ($currentIndex !== false && $currentIndex < $companeros->count() - 1) ? $companeros[$currentIndex + 1] : null;

        return view('calificaciones.preescolar_edit', compact(
            'alumno',
            'preescolarData',
            'periodosControl',
            'canEditAnyPeriod',
            'companeros',
            'prevAlumno',
            'nextAlumno'
        ));
    }

    /**
     * Guarda la evaluación de preescolar (G, W, NI y Days Absent) para el alumno.
     */
    public function save(Request $request, Alumno $alumno)
    {
        $alumno->load(['gradoGrupo']);

        if (!PreescolarBoletaService::usesCustomRubric($alumno)) {
            return redirect()->route('calificaciones.index')
                ->with('error', 'Este alumno no pertenece a un grado con formato especial de evaluación preescolar.');
        }

        $this->authorizeCapture($alumno);

        $request->validate([
            'rubros' => 'nullable|array',
            'rubros.*' => 'array',
            'rubros.*.*' => ['nullable', 'string', 'in:G,W,NI,g,w,ni'],
            'days_absent' => 'nullable|array',
            'days_absent.*' => ['nullable', 'integer', 'min:0', 'max:365'],
        ], [
            'rubros.*.*.in' => 'Las calificaciones de preescolar únicamente aceptan G (Good Progress), W (Working on Skill) o NI (Needs Improvement).',
            'days_absent.*.integer' => 'Los días de inasistencia deben ser un número entero.',
            'days_absent.*.min' => 'Los días de inasistencia no pueden ser negativos.',
            'days_absent.*.max' => 'Los días de inasistencia no pueden exceder 365.',
        ]);

        $gradoCode = PreescolarBoletaService::normalizeGrade($alumno->gradoGrupo->grado);
        $cicloActual = PreescolarBoletaService::getCicloActual();
        $validRubroKeys = PreescolarBoletaService::getAllRubroKeys($gradoCode);
        $periodosActivos = PeriodoControl::where('activo', true)->pluck('trimestre')->map(fn($v) => (int) $v)->toArray();
        $canEditAnyPeriod = Auth::user()->hasAnyRole(['administrador', 'coordinador']);
        $userId = Auth::id();

        $rubrosInput = $request->input('rubros', []);
        $daysInput = $request->input('days_absent', []);

        DB::transaction(function () use (
            $alumno,
            $cicloActual,
            $gradoCode,
            $validRubroKeys,
            $periodosActivos,
            $canEditAnyPeriod,
            $userId,
            $rubrosInput,
            $daysInput
        ) {
            foreach ($validRubroKeys as $rubroKey) {
                for ($t = 1; $t <= 3; $t++) {
                    if (!$canEditAnyPeriod && !in_array($t, $periodosActivos, true)) {
                        continue;
                    }

                    // Solo procesar si el campo vino en el request (trimestres deshabilitados no se envían)
                    if (!isset($rubrosInput[$rubroKey]) || !array_key_exists($t, $rubrosInput[$rubroKey])) {
                        continue;
                    }

                    $rawVal = $rubrosInput[$rubroKey][$t];
                    $cleanVal = is_null($rawVal) ? '' : strtoupper(trim((string) $rawVal));

                    if ($cleanVal !== '') {
                        EvaluacionPreescolar::updateOrCreate(
                            [
                                'alumno_id' => $alumno->id,
                                'ciclo' => $cicloActual,
                                'rubro_key' => $rubroKey,
                                'trimestre' => $t,
                            ],
                            [
                                'grado' => $gradoCode,
                                'valor' => $cleanVal,
                                'updated_by' => $userId,
                            ]
                        );
                    } else {
                        EvaluacionPreescolar::where([
                            'alumno_id' => $alumno->id,
                            'ciclo' => $cicloActual,
                            'rubro_key' => $rubroKey,
                            'trimestre' => $t,
                        ])->delete();
                    }
                }
            }

            // Días de inasistencia (Days Absent)
            for ($t = 1; $t <= 3; $t++) {
                if (!$canEditAnyPeriod && !in_array($t, $periodosActivos, true)) {
                    continue;
                }
                if (!array_key_exists($t, $daysInput)) {
                    continue;
                }

                $rawDays = $daysInput[$t];
                if ($rawDays !== null && trim((string) $rawDays) !== '') {
                    EvaluacionPreescolar::updateOrCreate(
                        [
                            'alumno_id' => $alumno->id,
                            'ciclo' => $cicloActual,
                            'rubro_key' => 'days_absent',
                            'trimestre' => $t,
                        ],
                        [
                            'grado' => $gradoCode,
                            'valor' => (string) intval($rawDays),
                            'updated_by' => $userId,
                        ]
                    );
                } else {
                    EvaluacionPreescolar::where([
                        'alumno_id' => $alumno->id,
                        'ciclo' => $cicloActual,
                        'rubro_key' => 'days_absent',
                        'trimestre' => $t,
                    ])->delete();
                }
            }
        });

        $msg = "Evaluación de {$alumno->nombre_completo} guardada exitosamente.";

        if ($request->input('action') === 'save_and_next' && $request->filled('next_alumno_id')) {
            return redirect()->route('calificaciones.preescolar.edit', $request->input('next_alumno_id'))
                ->with('success', $msg);
        }

        return redirect()->route('calificaciones.preescolar.edit', $alumno->id)
            ->with('success', $msg);
    }
}
