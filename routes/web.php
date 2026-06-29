<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ProjectFileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupervisorDashboardController;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Supervisors
    Route::get('/supervisors', [SupervisorController::class,'index'])->name('supervisors.index');
    Route::get('/supervisors/create', [SupervisorController::class,'create']);
    Route::post('/supervisors', [SupervisorController::class,'store']);

    // Students
    Route::get('/students', [StudentController::class,'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class,'create']);
    Route::post('/students', [StudentController::class,'store']);



    // Departments
    Route::get('/departments', [DepartmentController::class,'index'])->name('departments.index');
    Route::get('/departments/create', [DepartmentController::class,'create']);
    Route::post('/departments', [DepartmentController::class,'store']);

    // Projects
    Route::get('/projects', [ProjectController::class,'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class,'create']);
    Route::post('/projects', [ProjectController::class,'store']);
    Route::get('/projects/{project}/edit', [ProjectController::class,'edit']);
    Route::put('/projects/{project}', [ProjectController::class,'update']);
    Route::delete('/projects/{project}', [ProjectController::class,'destroy']);

    // Evaluations
    Route::get('/evaluations', [EvaluationController::class,'index']);
    Route::get('/evaluations/create', [EvaluationController::class,'create']);
    Route::post('/evaluations', [EvaluationController::class,'store']);

    // Files
    Route::get('/files', [ProjectFileController::class,'index']);
    Route::get('/files/create', [ProjectFileController::class,'create']);
    Route::post('/files', [ProjectFileController::class,'store']);

});

/*
|--------------------------------------------------------------------------
| Student
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:student'])->group(function () {

    Route::get('/students/dashboard', [StudentController::class, 'dashboard'])
    ->name('students.dashboard');

    Route::get('/students/files', [ProjectFileController::class, 'studentIndex'])
    ->name('students.files');
    Route::get('/students/files/create', [ProjectFileController::class, 'studentCreate'])
    ->name('students.files.create');
    Route::post('/students/files', [ProjectFileController::class, 'studentStore'])
    ->name('students.files.store');

    
    Route::delete('/files/{id}', [ProjectFileController::class, 'destroy'])->name('files.destroy');
    Route::get('/files/{id}/edit', [ProjectFileController::class,'edit'])->name('files.edit');
    Route::put('/files/{id}', [ProjectFileController::class,'update'])->name('files.update');


   


});

/*
|--------------------------------------------------------------------------
| Supervisor
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:supervisor'])->group(function () {

    Route::get('/supervisors/dashboard', [SupervisorDashboardController::class, 'index'])
        ->name('supervisors.dashboard');

    // مسار عرض صفحة تفاصيل ومراجعة المشروع
    Route::get('/supervisors/projects/{id}/review', [SupervisorDashboardController::class, 'review'])
        ->name('supervisors.projects.review');

    // مسار حفظ التقييم والدرجات للمشروع
    Route::post('/supervisors/projects/{id}/evaluate', [SupervisorDashboardController::class, 'evaluate'])
        ->name('supervisors.projects.evaluate');

});

