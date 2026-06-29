<x-app-layout>

    <div class="container py-4">
    
        <h2 class="mb-4">
            Add Project
        </h2>
    
        <form action="/projects" method="POST">
    
            @csrf
    
            <div class="mb-3">
    
                <label class="form-label">
                    Project Title
                </label>
    
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    required>
    
            </div>
    
            <div class="mb-3">
    
                <label class="form-label">
                    Department
                </label>
    
                <select
                    name="department_id"
                    class="form-control">
    
                    @foreach($departments as $department)
    
                    <option value="{{ $department->id }}">
                        {{ $department->name }}
                    </option>
    
                    @endforeach
    
                </select>
    
            </div>

            <div class="mb-3">

                <label>Supervisor</label>
                
                <select name="supervisor_id"
                        class="form-control">
                
                    @foreach($supervisors as $supervisor)
                
                        <option value="{{ $supervisor->id }}">
                            {{ $supervisor->name }}
                        </option>
                
                    @endforeach
                
                </select>
                
                </div>
                
    
            <div class="mb-3">
    
                <label class="form-label">
                    Description
                </label>
    
                <textarea
                    name="description"
                    class="form-control"></textarea>
    
            </div>
    
            <button
                type="submit"
                class="btn btn-primary">
    
                Save Project
    
            </button>
    
        </form>
    
    </div>
    
    </x-app-layout>
    