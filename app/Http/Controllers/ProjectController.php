<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\Supervisor;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['department', 'supervisor'])->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $departments = Department::all();
        $supervisors = Supervisor::all();
    
        return view(
            'projects.create',
            compact('departments', 'supervisors')
        );
    }
    

    public function store(Request $request)
    {
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'department_id' => $request->department_id,
            'supervisor_id' => $request->supervisor_id,
            'status' => 'Pending'
        ]);



        return redirect('/projects');
    }







    
    public function edit(Project $project)
{
    $departments = Department::all();
    $supervisors = Supervisor::all();

    return view('projects.edit', compact(
        'project',
        'departments',
        'supervisors'
    ));
}

public function update(Request $request, Project $project)
{
    $request->validate([
        'title' => 'required',
        'department_id' => 'required',
        'supervisor_id' => 'required',
        'status' => 'required'
    ]);

    $project->update($request->all());

    return redirect('/projects')
        ->with('success', 'Project updated successfully.');
}

public function destroy(Project $project)
{
    $project->delete();

    return redirect('/projects')
        ->with('success', 'Project deleted successfully.');
}







}

