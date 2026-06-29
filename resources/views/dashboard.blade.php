<x-app-layout>

    <div class="container-fluid">
    
        <div class="mb-4">
    
            <h2 class="fw-bold">Dashboard</h2>
    
            <p class="text-muted">
                Welcome {{ Auth::user()->name }}
            </p>
    
        </div>
    
        <div class="row">
    
            <div class="col-md-4 mb-4">
    
                <div class="card shadow border-0">
    
                    <div class="card-body">
    
                        <div class="d-flex justify-content-between align-items-center">
    
                            <div>
    
                                <h6 class="text-muted">Projects</h6>
    
                                <h2>{{ $projects }}</h2>
    
                            </div>
    
                            <i class="bi bi-folder-fill fs-1 text-primary"></i>
    
                        </div>
    
                    </div>
    
                </div>
    
            </div>
    
            <div class="col-md-4 mb-4">
    
                <div class="card shadow border-0">
    
                    <div class="card-body">
    
                        <div class="d-flex justify-content-between align-items-center">
    
                            <div>
    
                                <h6 class="text-muted">Departments</h6>
    
                                <h2>{{ $departments }}</h2>
    
                            </div>
    
                            <i class="bi bi-building fs-1 text-success"></i>
    
                        </div>
    
                    </div>
    
                </div>
    
            </div>
    
            <div class="col-md-4 mb-4">
    
                <div class="card shadow border-0">
    
                    <div class="card-body">
    
                        <div class="d-flex justify-content-between align-items-center">
    
                            <div>
    
                                <h6 class="text-muted">Users</h6>
    
                                <h2>{{ $users }}</h2>
    
                            </div>
    
                            <i class="bi bi-people-fill fs-1 text-danger"></i>
    
                        </div>
    
                    </div>
    
                </div>
    
            </div>
    
        </div>
    
        <div class="card shadow border-0">
    
            <div class="card-header bg-primary text-white">
    
                GPMS Information
    
            </div>
    
            <div class="card-body">
    
                <h5>Graduation Project Management System</h5>
    
                <p class="mb-0">
                    Manage graduation projects, departments, supervisors,
                    students, evaluations and project files through one system.
                </p>
    
            </div>
    
        </div>
    
    </div>
    
    </x-app-layout>
    