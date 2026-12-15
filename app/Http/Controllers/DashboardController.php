<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Candidate;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_employees'    => Employee::count(),
            'active_employees'   => Employee::whereHas('employmentStatus', fn($q) => $q->where('code', 'active'))->count(),
            'probation_employees' => Employee::whereHas('employmentStatus', fn($q) => $q->where('code', 'probation'))->count(),
            'total_candidates'   => Candidate::count(),
            'new_candidates'     => Candidate::where('status', 'new')->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
