<x-student-layout>

    <div class="container mt-5">
    
    <div class="row justify-content-center">
    
    <div class="col-md-6">
    
    <div class="card shadow">
    
    <div class="card-header bg-warning text-dark">
    
    Edit File
    
    </div>
    
    <div class="card-body">
    
    <form action="{{ route('files.update',$file->id) }}"
    method="POST"
    enctype="multipart/form-data">
    
    @csrf
    @method('PUT')
    
    <div class="mb-3">
    
    <label class="form-label">
    
    Title
    
    </label>
    
    <input
    type="text"
    name="title"
    class="form-control"
    value="{{ $file->title }}">
    
    </div>
    
    <div class="mb-3">
    
    <label class="form-label">
    
    Replace File
    
    </label>
    
    <input
    type="file"
    name="file"
    class="form-control">
    
    </div>
    
    <button
    class="btn btn-warning">
    
    Update File
    
    </button>
    
    <a
    href="{{ route('students.files') }}"
    class="btn btn-secondary">
    
    Cancel
    
    </a>
    
    </form>
    
    </div>
    
    </div>
    
    </div>
    
    </div>
    
    </div>
    
    </x-student-layout>
    