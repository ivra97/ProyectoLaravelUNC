<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $projects = Project::query()
            ->when((int) $request->session()->get('tipo') !== 1, function ($query) use ($request) {
                $query->whereIn('id', DB::table('usuario_x_proyecto')
                    ->select('proyecto')
                    ->where('usuario', (int) $request->session()->get('usuario_id')));
            })
            ->select('id', 'titulo')
            ->orderBy('id')
            ->get();

        return view('dashboard', [
            'projects' => $projects,
        ]);
    }
}
