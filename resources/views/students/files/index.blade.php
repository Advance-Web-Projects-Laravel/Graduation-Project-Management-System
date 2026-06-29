<x-student-layout>

    <div class="container mt-4">
    
        <h2>My Project Files</h2>
    
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    
        <a href="{{ route('students.files.create') }}"
           class="btn btn-success mb-3">
            Upload New File
        </a>
    
        <table class="table table-bordered">
    
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Project</th>
                    <th>File</th>
                    
                </tr>
            </thead>
    
            <tbody>
    
            @foreach($files as $file)
    
                <tr>
    
                    <td>{{ $file->title }}</td>

                    <td>{{ $file->project->title }}</td>
                    
                    <td>

                        <a href="{{ asset('storage/'.$file->file_path) }}"
                        class="btn btn-primary btn-sm">
                        Download
                        </a>

                        <a href="{{ route('files.edit',$file->id) }}"
                            class="btn btn-warning btn-sm">
                            
                            Edit
                            
                            </a>
                            
                        
                        <form action="{{ route('files.destroy',$file->id) }}"
                        method="POST"
                        style="display:inline;">
                        
                        @csrf
                        @method('DELETE')
                        
                        <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this file?')">
                        
                        Delete
                        
                        </button>
                        
                        </form>
                        
                        </td>
                        
                    
    
                </tr>
    
            @endforeach
    
            </tbody>
    
        </table>
    
    </div>
    
    </x-student-layout>
    