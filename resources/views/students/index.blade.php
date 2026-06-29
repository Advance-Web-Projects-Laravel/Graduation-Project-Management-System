<x-app-layout>

    <div class="container py-4">
    
    <h2>Students</h2>
    
    <a href="/students/create"
    class="btn btn-primary mb-3">
    Add Student
    </a>
    
    <table class="table table-bordered">
    
    <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Level</th>
    <th>Project</th>
    </tr>
    
    @foreach($students as $student)
    
    <tr>
    <td>{{ $student->id }}</td>
    <td>{{ $student->name }}</td>
    <td>{{ $student->email }}</td>
    <td>{{ $student->level }}</td>
    <td>{{ $student->project->title ?? 'No Project' }}</td>
    </tr>
    
    @endforeach
    
    </table>
    
    </div>
    
    </x-app-layout>
    