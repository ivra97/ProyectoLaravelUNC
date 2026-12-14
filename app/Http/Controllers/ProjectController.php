<?php

namespace App\Http\Controllers;

use App\Support\ProjectAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function show(Request $request, int $projectId, ProjectAccess $projectAccess): View
    {
        $project = $projectAccess->findOrFail($request, $projectId);

        $objectives = DB::table('objetivos_especificos')
            ->where('proyecto', $projectId)
            ->orderBy('id')
            ->get(['id', 'nombre']);

        $indicators = DB::table('indicadores')
            ->where('proyecto', $projectId)
            ->orderBy('id')
            ->get(['id', 'nombre', 'tipo', 'maximo', 'formulacion']);

        $latestAdvances = DB::table('grados_avance')
            ->select('actividad', DB::raw('MAX(id) AS latest_id'))
            ->groupBy('actividad');

        $activities = DB::table('actividades')
            ->join('objetivos_especificos', 'objetivos_especificos.id', '=', 'actividades.objetivoEspecifico')
            ->leftJoinSub($latestAdvances, 'latest_advances', function ($join) {
                $join->on('latest_advances.actividad', '=', 'actividades.id');
            })
            ->leftJoin('grados_avance', 'grados_avance.id', '=', 'latest_advances.latest_id')
            ->where('actividades.proyecto', $projectId)
            ->orderBy('actividades.objetivoEspecifico')
            ->orderBy('actividades.id')
            ->get([
                'actividades.id',
                'actividades.nombre',
                'actividades.tipo',
                'actividades.inicio2',
                'actividades.fin2',
                'actividades.objetivoEspecifico',
                'objetivos_especificos.nombre AS objetivo_nombre',
                'grados_avance.estado AS estado',
            ])
            ->map(function ($activity) {
                $activity->inicio2_humano = $this->formatPeriod($activity->inicio2);
                $activity->fin2_humano = $this->formatPeriod($activity->fin2);

                return $activity;
            })
            ->groupBy('objetivoEspecifico');

        return view('projects.show', [
            'project' => $project,
            'objectives' => $objectives,
            'indicators' => $indicators,
            'activities' => $activities,
        ]);
    }

    private function formatPeriod(?string $period): string
    {
        if ($period === null || ! ctype_digit($period)) {
            return $period ?: 'Sin fecha';
        }

        $period = (int) $period;
        $quarter = intdiv($period, 100);
        $year = $period % 100;

        if ($quarter < 1 || $quarter > 4) {
            return 'Sin fecha';
        }

        return $quarter.'º trimestre de 20'.str_pad((string) $year, 2, '0', STR_PAD_LEFT);
    }
}
