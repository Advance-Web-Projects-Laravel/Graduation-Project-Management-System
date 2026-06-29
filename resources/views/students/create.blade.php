<x-app-layout>

    <div class="container py-4">
    
    <h2>Add Student</h2>
    
    <form action="/students" method="POST">
    
    @csrf


    <div class="mb-3">
    <label>User Account</label>

    <select name="user_id" class="form-control">

        @foreach($users as $user)

            <option value="{{ $user->id }}">
                {{ $user->name }}
            </option>

        @endforeach

    </select>
    </div>

    

    
    <div class="mb-3">
    <label>Name</label>
    <input type="text"
    name="name"
    class="form-control">
    </div>
    
    <div class="mb-3">
    <label>Email</label>
    <input type="email"
    name="email"
    class="form-control">
    </div>
    
    <div class="mb-3">
    <label>Level</label>
    <input type="text"
    name="level"
    class="form-control">
    </div>
    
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
    
    <button class="btn btn-success">
    Save Student
    </button>
    
    </form>
    
    </div>
    
    </x-app-layout>
    