<?php

namespace App\Http\Controllers;

use App\Models\Pieza;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with reports
     */
    public function index()
    {
        // Obtener todos los proyectos para el formulario de edición
        $projects = Project::all();
        
        // A. Reporte de piezas pendientes agrupadas por proyecto
        $pendingReport = $this->getPendingPiecesReport();
        
        // B. Datos para gráfico de piezas por proyecto
        $chartData = $this->getProjectChartData();
        
        return Inertia::render('Dashboard', [
            'projects' => $projects,
            'pendingReport' => $pendingReport,
            'chartData' => $chartData,
        ]);
    }
    
    /**
     * A. Generar reporte de piezas pendientes agrupadas por proyecto
     */
    private function getPendingPiecesReport()
    {
        $report = Project::with(['bloques.piezas' => function ($query) {
            $query->where('estado', 'pendiente')
                  ->with('user:id,name');
        }])
        ->get()
        ->map(function ($project) {
            $pendingPieces = [];
            
            foreach ($project->bloques as $bloque) {
                foreach ($bloque->piezas as $pieza) {
                    $pendingPieces[] = [
                        'id' => $pieza->id,
                        'name' => $pieza->name,
                        'bloque_name' => $bloque->name,
                        'bloque_code' => $bloque->code,
                        'peso_teorico' => $pieza->peso_teorico,
                        'user_name' => $pieza->user ? $pieza->user->name : 'Sin asignar',
                    ];
                }
            }
            
            return [
                'project_id' => $project->id,
                'project_name' => $project->name,
                'total_pending' => count($pendingPieces),
                'pieces' => $pendingPieces,
            ];
        })
        ->filter(function ($projectReport) {
            return $projectReport['total_pending'] > 0;
        })
        ->values();
        
        return $report;
    }
    
    /**
     * B. Generar datos para gráfico de piezas por proyecto (pendientes vs fabricadas)
     */
    private function getProjectChartData()
    {
        $projects = Project::with(['bloques.piezas'])
            ->get()
            ->map(function ($project) {
                $allPieces = $project->bloques->flatMap->piezas;
                
                $pendingCount = $allPieces->where('estado', 'pendiente')->count();
                $completedCount = $allPieces->where('estado', 'completado')->count();
                $inProgressCount = $allPieces->where('estado', 'en_proceso')->count();
                
                return [
                    'project_id' => $project->id,
                    'project_name' => $project->name,
                    'pending' => $pendingCount,
                    'completed' => $completedCount,
                    'in_progress' => $inProgressCount,
                    'total' => $allPieces->count(),
                ];
            })
            ->filter(function ($projectData) {
                return $projectData['total'] > 0;
            })
            ->values();
        
        return [
            'labels' => $projects->pluck('project_name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Pendientes',
                    'data' => $projects->pluck('pending')->toArray(),
                    'backgroundColor' => 'rgba(239, 68, 68, 0.8)', // red-500
                    'borderColor' => 'rgba(239, 68, 68, 1)',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'En Proceso',
                    'data' => $projects->pluck('in_progress')->toArray(),
                    'backgroundColor' => 'rgba(251, 191, 36, 0.8)', // amber-400
                    'borderColor' => 'rgba(251, 191, 36, 1)',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Completadas',
                    'data' => $projects->pluck('completed')->toArray(),
                    'backgroundColor' => 'rgba(34, 197, 94, 0.8)', // green-500
                    'borderColor' => 'rgba(34, 197, 94, 1)',
                    'borderWidth' => 1,
                ],
            ],
        ];
    }
}
