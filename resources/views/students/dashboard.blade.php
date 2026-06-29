<x-student-layout>

    <div class="container mt-4">
        <div class="card shadow">
            
            <div class="card-header bg-primary text-white">
                Student Dashboard
            </div>
            
            <div class="card-body">
                <h4>Welcome, {{ $student->name }}</h4>
                <hr>
                
                <p>
                    <strong>Email :</strong>
                    {{ $student->email }}
                </p>
                
                <p>
                    <strong>Level :</strong>
                    {{ $student->level }}
                </p>
                
                @if($student->project)
                    <p>
                        <strong>Project :</strong>
                        {{ $student->project->title }}
                    </p>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('students.files') }}" class="btn btn-primary">
                        My Files
                    </a>
                    
                    <a href="{{ route('students.files.create') }}" class="btn btn-success">
                        Upload File
                    </a>
                </div>
            </div>
            
        </div>
    </div>

</x-student-layout>