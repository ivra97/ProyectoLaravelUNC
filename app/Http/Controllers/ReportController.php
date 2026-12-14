<?php

namespace App\Http\Controllers;

use App\Support\ProjectAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function show(Request $request, int $projectId, ProjectAccess $projectAccess): View
    {
        $project = $projectAccess->findOrFail($request, $projectId);
        $report = DB::table('informe_avance')
            ->where('proyecto', $projectId)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->first(['fecha', 'informe']);

        return view('reports.show', [
            'project' => $project,
            'report' => $report,
        ]);
    }
}
