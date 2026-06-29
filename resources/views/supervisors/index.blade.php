<x-app-layout>

    <div class="container py-4">
    
        <div class="d-flex justify-content-between mb-4">
            <h2>Supervisors</h2>
    
            <a href="/supervisors/create"
               class="btn btn-primary">
                Add Supervisor
            </a>
        </div>
    
        <table class="table table-bordered">
    
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Specialization</th>
            </tr>
    
            @foreach($supervisors as $supervisor)
    
            <tr>
                <td>{{ $supervisor->id }}</td>
                <td>{{ $supervisor->name }}</td>
                <td>{{ $supervisor->email }}</td>
                <td>{{ $supervisor->specialization }}</td>
            </tr>
    
            @endforeach
    
        </table>
    
    </div>
    
    </x-app-layout>
    
    