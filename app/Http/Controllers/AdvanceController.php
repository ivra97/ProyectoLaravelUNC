<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdvanceRequest;
use App\Support\AdvanceStatus;
use App\Support\ProjectAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AdvanceController extends Controller
{
    public function create(Request $request, int $projectId, ProjectAccess $projectAccess): View
    {
        $project = $projectAccess->findOrFail($request, $projectId);
        $selectedActivityId = null;

        if ($request->query->has('activity')) {
            $requestedActivityId = $request->query('activity');
            abort_unless(is_string($requestedActivityId) && ctype_digit($requestedActivityId), 404);
            $selectedActivityId = (int) $requestedActivityId;

            $activityBelongsToProject = DB::table('actividades')
                ->where('proyecto', $projectId)
                ->where('id', $selectedActivityId)
                ->exists();

            abort_unless($activityBelongsToProject, 404);
        }

        $activities = DB::table('actividades')
            ->where('proyecto', $projectId)
            ->orderBy('id')
            ->get(['id', 'nombre']);
        $selectedActivityIds = old('activity_ids', []);

        if (! is_array($selectedActivityIds)) {
            $selectedActivityIds = [];
        }

        if ($selectedActivityIds === [] && $selectedActivityId !== null) {
            $selectedActivityIds = [(string) $selectedActivityId];
        }

        return view('advances.create', [
            'project' => $project,
            'activities' => $activities,
            'statuses' => AdvanceStatus::values(),
            'selectedActivityIds' => array_map('strval', $selectedActivityIds),
        ]);
    }

    public function index(Request $request, int $projectId, ProjectAccess $projectAccess): View
    {
        $project = $projectAccess->findOrFail($request, $projectId);
        $advances = DB::table('grados_avance')
            ->join('actividades', 'actividades.id', '=', 'grados_avance.actividad')
            ->where('grados_avance.proyecto', $projectId)
            ->where('grados_avance.activo', 1)
            ->orderByDesc('grados_avance.fecha')
            ->orderByDesc('grados_avance.id')
            ->get([
                'grados_avance.id',
                'grados_avance.fecha',
                'grados_avance.estado',
                'grados_avance.observaciones',
                'grados_avance.justificacion',
                'grados_avance.fuenteValidacion',
                'actividades.nombre AS actividad',
            ])
            ->map(function ($advance) use ($projectId) {
                $advance->archivoDisponible = $this->proofFileExists($projectId, $advance->fuenteValidacion);

                return $advance;
            });

        return view('advances.index', [
            'project' => $project,
            'advances' => $advances,
            'canEdit' => in_array((int) $request->session()->get('tipo'), [1, 5], true),
        ]);
    }

    public function store(StoreAdvanceRequest $request, int $projectId): RedirectResponse
    {
        $validated = $request->validated();

        $activityIds = array_map('intval', $validated['activity_ids']);
        $matchingActivities = DB::table('actividades')
            ->where('proyecto', $projectId)
            ->whereIn('id', $activityIds)
            ->count();

        abort_unless($matchingActivities === count($activityIds), 422, 'Una o más actividades no pertenecen a este proyecto.');

        $file = $request->file('fuente');
        $fileName = '';
        $filePath = null;

        if ($file !== null) {
            $fileName = Str::uuid()->toString().'.'.strtolower($file->getClientOriginalExtension());
            $filePath = 'fuenteValidacion/'.$projectId.'/'.$fileName;
            $storedPath = Storage::disk('local')->putFileAs(
                'fuenteValidacion/'.$projectId,
                $file,
                $fileName
            );

            if ($storedPath === false) {
                throw new \RuntimeException('No se pudo guardar el archivo de verificación.');
            }
        }

        try {
            DB::transaction(function () use ($validated, $activityIds, $projectId, $request, $fileName): void {
                foreach ($activityIds as $activityId) {
                    DB::table('grados_avance')->insert([
                        'proyecto' => $projectId,
                        'actividad' => $activityId,
                        'fecha' => now(),
                        'fuenteValidacion' => $fileName,
                        'estado' => $validated['estado'],
                        'observaciones' => $validated['observaciones'] ?? '',
                        'justificacion' => $validated['justificacion'] ?? '',
                        'usuario' => (int) $request->session()->get('usuario_id'),
                        'inicio' => $validated['inicio'] ?? '',
                        'fin' => $validated['fin'] ?? '',
                        'activo' => 1,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($filePath !== null && ! Storage::disk('local')->delete($filePath)) {
                Log::error('No se pudo limpiar un archivo de verificación tras fallar el registro de avances.', [
                    'path' => $filePath,
                ]);
            }

            throw $exception;
        }

        return redirect()
            ->route('projects.advances.index', $projectId)
            ->with('status', 'Avance registrado correctamente.');
    }

    public function destroy(Request $request, int $projectId, int $advanceId, ProjectAccess $projectAccess): RedirectResponse
    {
        $projectAccess->findOrFail($request, $projectId);

        $updated = DB::table('grados_avance')
            ->where('id', $advanceId)
            ->where('proyecto', $projectId)
            ->where('activo', 1)
            ->update(['activo' => 0]);

        abort_if($updated === 0, 404);

        return redirect()
            ->route('projects.advances.index', $projectId)
            ->with('status', 'Avance eliminado correctamente.');
    }

    public function download(Request $request, int $projectId, int $advanceId, ProjectAccess $projectAccess)
    {
        $projectAccess->findOrFail($request, $projectId);

        $advance = DB::table('grados_avance')
            ->where('id', $advanceId)
            ->where('proyecto', $projectId)
            ->where('activo', 1)
            ->first(['fuenteValidacion']);

        abort_if($advance === null || $advance->fuenteValidacion === '', 404);

        $fileName = $advance->fuenteValidacion;
        abort_unless(basename($fileName) === $fileName, 404);

        $path = 'fuenteValidacion/'.$projectId.'/'.$fileName;
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->download($path);
        }

        abort(404);
    }

    private function proofFileExists(int $projectId, string $fileName): bool
    {
        if ($fileName === '' || basename($fileName) !== $fileName) {
            return false;
        }

        return Storage::disk('local')->exists('fuenteValidacion/'.$projectId.'/'.$fileName);
    }
}
