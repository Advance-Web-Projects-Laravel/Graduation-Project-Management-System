<x-app-layout>

    <div class="container mt-4">
    
        <h2>Edit Project</h2>
    
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    
        <form action="/projects/{{ $project->id }}" method="POST">
    
            @csrf
            @method('PUT')
    
            <div class="mb-3">
                <label class="form-label">Project Title</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ $project->title }}"
                    required>
            </div>
    
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="4">{{ $project->description }}</textarea>
            </div>
    
            <div class="mb-3">
                <label class="form-label">Department</label>
    
                <select name="department_id" class="form-control">
    
                    @foreach($departments as $department)
    
                        <option
                            value="{{ $department->id }}"
                            {{ $department->id == $project->department_id ? 'selected' : '' }}>
    
                            {{ $department->name }}
    
                        </option>
    
                    @endforeach
    
                </select>
    
            </div>
    
            <div class="mb-3">
                <label class="form-label">Supervisor</label>
    
                <select name="supervisor_id" class="form-control">
    
                    @foreach($supervisors as $supervisor)
    
                        <option
                            value="{{ $supervisor->id }}"
                            {{ $supervisor->id == $project->supervisor_id ? 'selected' : '' }}>
    
                            {{ $supervisor->name }}
    
                        </option>
    
                    @endforeach
    
                </select>
    
            </div>
    
            <div class="mb-3">
                <label class="form-label">Status</label>
    
                <select name="status" class="form-control">
    
                    <option value="Pending" {{ $project->status == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>
    
                    <option value="In Progress" {{ $project->status == 'In Progress' ? 'selected' : '' }}>
                        In Progress
                    </option>
    
                    <option value="Completed" {{ $project->status == 'Completed' ? 'selected' : '' }}>
                        Completed
                    </option>
    
                </select>
    
            </div>
    
            <button type="submit" class="btn btn-primary">
                Update Project
            </button>
    
            <a href="/projects" class="btn btn-secondary">
                Cancel
            </a>
    
        </form>
    
    </div>
    
    </x-app-layout>
    