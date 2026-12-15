<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the application dashboard with student statistics.
     */
    public function __invoke(): Response
    {
        $recentSince = now()->subDays(30)->startOfDay();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total' => Student::query()->count(),
                'garcons' => Student::query()->where('sexe', 'M')->count(),
                'filles' => Student::query()->where('sexe', 'F')->count(),
                'recent' => Student::query()
                    ->whereDate('date_inscription', '>=', $recentSince)
                    ->count(),
            ],
            'latestStudents' => Student::query()
                ->latest('date_inscription')
                ->latest('id')
                ->limit(6)
                ->get(),
            'filieres' => Student::query()
                ->select('filiere', DB::raw('count(*) as total'))
                ->groupBy('filiere')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
        ]);
    }
}
