<x-app-layout>

    <div class="container py-4">
    
    <h2>Add Supervisor</h2>
    
    <form action="/supervisors" method="POST">
    
    @csrf
    
    <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control">
    </div>
    
    <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control">
    </div>
    
    <div class="mb-3">
    <label>Specialization</label>
    <input type="text" name="specialization" class="form-control">
    </div>
    
    <button class="btn btn-success">
    Save Supervisor
    </button>
    
    </form>
    
    </div>
    
    </x-app-layout>
    