<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectFile;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;



class ProjectFileController extends Controller
{
    public function index()
{
    $files = ProjectFile::with('project')
    ->whereHas('project', function ($q) {
        $q->where('student_id', Auth::id());
    })
    ->get();

    return view('files.index', compact('files'));
}


public function create()
{
    $projects = Project::where('student_id', Auth::id())->get();

    return view('files.create', compact('projects'));

}

public function store(Request $request)
{
    $request->validate([
        'project_id' => 'required',
        'title' => 'required',
        'file' => 'required|mimes:pdf,doc,docx|max:5120'
    ]);

    $path = $request->file('file')->store('projects', 'public');

    $project = Project::where('id', $request->project_id)
                  ->where('student_id', Auth::id())
                  ->firstOrFail();

ProjectFile::create([
    'project_id' => $project->id,
    'title' => $request->title,
    'file_path' => $path
]);





    return redirect('/files')->with('success', 'File uploaded successfully.');
}






public function studentIndex()
{
    $student = Auth::user()->student;

    $files = ProjectFile::where('project_id', $student->project_id)->get();

    return view('students.files.index', compact('files'));
}


public function studentCreate()
{
    return view('students.files.create');
}


public function studentStore(Request $request)
{
    $request->validate([
        'title' => 'required',
        'file' => 'required|mimes:pdf,doc,docx|max:5120'
    ]);

    $student = Auth::user()->student;

    $path = $request->file('file')->store('projects', 'public');

    ProjectFile::create([
        'project_id' => $student->project_id,
        'title' => $request->title,
        'file_path' => $path
    ]);

    return redirect()->route('students.files')
        ->with('success', 'File uploaded successfully.');
}


public function destroy($id)
{
    $student = Auth::user()->student;

    $file = ProjectFile::where('id', $id)
        ->where('project_id', $student->project_id)
        ->firstOrFail();
    

    if (file_exists(storage_path('app/public/' . $file->file_path))) {
        unlink(storage_path('app/public/' . $file->file_path));
    }

    $file->delete();

    return redirect('/files')->with('success', 'File deleted successfully.');
}



public function edit($id)
{
    $student = Auth::user()->student;

$file = ProjectFile::where('id', $id)
    ->where('project_id', $student->project_id)
    ->firstOrFail();

    $projects = Project::where('id', $student->project_id)->get();

    return view('students.files.edit', compact('file', 'projects'));
}





public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required',
        'file' => 'nullable|mimes:pdf,doc,docx|max:5120'
    ]);

    $student = Auth::user()->student;

    $file = ProjectFile::where('id', $id)
        ->where('project_id', $student->project_id)
        ->firstOrFail();

    $file->title = $request->title;

    if ($request->hasFile('file')) {

        if (file_exists(storage_path('app/public/' . $file->file_path))) {
            unlink(storage_path('app/public/' . $file->file_path));
        }

        $path = $request->file('file')->store('projects', 'public');

        $file->file_path = $path;
    }

    $file->save();

    return redirect()->route('students.files')
        ->with('success', 'File updated successfully.');
}












}
