<?php

namespace App\Support;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectAccess
{
    public function findOrFail(Request $request, int $projectId): Project
    {
        $userId = (int) $request->session()->get('usuario_id');
        $userType = (int) $request->session()->get('tipo');

        abort_unless($userId > 0 && in_array($userType, [1, 5, 6], true), 403);

        $project = Project::query()->findOrFail($projectId);

        if ($userType !== 1) {
            $hasAccess = DB::table('usuario_x_proyecto')
                ->where('usuario', $userId)
                ->where('proyecto', $projectId)
                ->exists();

            abort_unless($hasAccess, 403);
        }

        return $project;
    }
}
