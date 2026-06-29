<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Evaluation;
use App\Models\ProjectFile; // تأكد من اسم الموديل الخاص بالملفات لديك
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupervisorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = Project::where('supervisor_id', $user->id)->get();
        $projectsCount = $projects->count();
        $evaluationsCount = Evaluation::where('evaluator', $user->name)->count();

        return view('supervisors.dashboard', compact('projects', 'projectsCount', 'evaluationsCount'));
    }

    // صفحة مراجعة المشروع والملفات والطلاب
    public function review($id)
    {
        // جلب المشروع مع الطلاب والملفات المرتبطة به للتأكد من كفاءة الاستعلام
        $project = Project::with(['students', 'files'])->findOrFail($id);

        // جلب التقييمات السابقة لهذا المشروع إن وجدت
        $evaluations = Evaluation::where('project_id', $id)->get();

        return view('supervisors.review', compact('project', 'evaluations'));
    }

    // رصد وتخزين التقييم الجديد
    public function evaluate(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|numeric|min:0|max:100',
            'comments' => 'nullable|string',
        ]);

        Evaluation::create([
            'project_id' => $id,
            'evaluator' => Auth::user()->name, // اسم المشرف الحالي
            'score' => $request->score,
            'comments' => $request->comments
        ]);

        return redirect()->route('supervisors.projects.review', $id)
                         ->with('success', 'Evaluation submitted successfully!');
    }
}