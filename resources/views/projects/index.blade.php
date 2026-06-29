<x-app-layout>

    <div class="container py-4">
    
        <div class="d-flex justify-content-between mb-4">
    
            <h2>Projects</h2>
    
            <a href="/projects/create" class="btn btn-primary">
                Add Project
            </a>
    
        </div>
    
        <table class="table table-bordered">
    
            <thead>
    
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Department</th>
                    <th>Supervisor</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
    
            </thead>
    
            <tbody>
    
            @foreach($projects as $project)
    
                <tr>
    
                    <td>{{ $project->id }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->department->name ?? 'N/A' }}</td>
                    <td>{{ $project->supervisor->name ?? 'N/A' }}</td>
                    <td>{{ $project->status }}</td>
    
                    <td>
    
                        <a href="/projects/{{ $project->id }}/edit"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
    
                        <form action="/projects/{{ $project->id }}"
                              method="POST"
                              style="display:inline;">
    
                            @csrf
                            @method('DELETE')
    
                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this project?')">
                                Delete
                            </button>
    
                        </form>
    
                    </td>
    
                </tr>
    
            @endforeach
    
            </tbody>
    
        </table>
    
    </div>
    
    </x-app-layout>
    