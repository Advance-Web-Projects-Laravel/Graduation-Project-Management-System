<x-app-layout>

    <div class="container py-4">
    
    <h2>Add Evaluation</h2>
    
    <form action="/evaluations" method="POST">
    
    @csrf
    
    <div class="mb-3">
    
    <label>Project</label>
    
    <select name="project_id"
    class="form-control">
    
    @foreach($projects as $project)
    
    <option value="{{ $project->id }}">
    {{ $project->title }}
    </option>
    
    @endforeach
    
    </select>
    
    </div>
    
    <div class="mb-3">
    <label>Evaluator</label>
    <input type="text"
    name="evaluator"
    class="form-control">
    </div>
    
    <div class="mb-3">
    <label>Score</label>
    <input type="number"
    name="score"
    class="form-control">
    </div>
    
    <div class="mb-3">
    <label>Comments</label>
    <textarea name="comments"
    class="form-control"></textarea>
    </div>
    
    <button class="btn btn-success">
    Save Evaluation
    </button>
    
    </form>
    
    </div>
    
    </x-app-layout>
    