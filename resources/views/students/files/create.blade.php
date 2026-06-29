<x-student-layout>

    <div class="container mt-4">
    
        <h2>Upload Project File</h2>
    
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    
        <form action="{{ route('students.files.store') }}" method="POST" enctype="multipart/form-data">
    
            @csrf
    
            <div class="mb-3">
                <label>File Title</label>
    
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    required>
            </div>
    
            <div class="mb-3">
                <label>Select File</label>
    
                <input
                    type="file"
                    name="file"
                    class="form-control"
                    required>
            </div>
    
            <button class="btn btn-primary">
                Upload
            </button>
    
        </form>
    
    </div>
    
    </x-student-layout>
    