<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\User;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('project')->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $projects = Project::all();
    
        $users = User::where('role', 'student')->get();
    
        return view('students.create', compact('projects', 'users'));
    }
    

    public function store(Request $request)
    {
        Student::create([
            'user_id'    => $request->user_id,
            'name'       => $request->name,
            'email'      => $request->email,
            'level'      => $request->level,
            'project_id' => $request->project_id
        ]);
    
        return redirect('/students');
    }

    public function dashboard()
{
    $student = auth()->user()->student;

    return view('students.dashboard', compact('student'));
}

    
}

