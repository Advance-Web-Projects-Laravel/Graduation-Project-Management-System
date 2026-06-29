<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\Evaluation;
use App\Models\ProjectFile;


class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'projects' => Project::count(),
            'departments' => Department::count(),
            'users' => User::count(),
            'students' => Student::count(),
            'supervisors' => Supervisor::count(),
            'evaluations' => Evaluation::count(),
            'files' => ProjectFile::count(),
        ]);
    }
    
}

