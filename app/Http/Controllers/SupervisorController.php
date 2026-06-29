<?php

namespace App\Http\Controllers;

use App\Models\Supervisor;
use Illuminate\Http\Request;

class SupervisorController extends Controller
{
    public function index()
    {
        $supervisors = Supervisor::all();
        return view('supervisors.index', compact('supervisors'));
    }

    public function create()
    {
        return view('supervisors.create');
    }

    public function store(Request $request)
    {
        Supervisor::create([
            'name' => $request->name,
            'email' => $request->email,
            'specialization' => $request->specialization
        ]);

        return redirect('/supervisors');
    }
}

