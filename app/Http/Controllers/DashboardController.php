<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'total' => Student::count(),
            'active' => Student::where('status', 'active')->count(),
            'graduated' => Student::where('status', 'graduated')->count(),
            'inactive' => Student::where('status', 'inactive')->count(),
        ];

        $latestStudents = Student::query()
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('dashboard', [
            'metrics' => $metrics,
            'latestStudents' => $latestStudents,
        ]);
    }
}
