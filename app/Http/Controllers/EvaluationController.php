<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Project;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::all();

        return view('evaluations.index',
        compact('evaluations'));
    }

    public function create()
    {
        $projects = Project::all();

        return view('evaluations.create',
        compact('projects'));
    }

    public function store(Request $request)
    {
        Evaluation::create([
            'project_id' => $request->project_id,
            'evaluator' => $request->evaluator,
            'score' => $request->score,
            'comments' => $request->comments
        ]);

        return redirect('/evaluations');
    }
}
