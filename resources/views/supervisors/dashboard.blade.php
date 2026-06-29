<x-supervisor-layout>
    <div class="container-fluid p-0">
        
        <div class="bg-white rounded-4 p-4 shadow-sm mb-4 d-flex justify-content-between align-items-center border-start border-4 border-success">
            <div>
                <h4 class="fw-bold text-dark mb-1">Welcome back, Dr. {{ Auth::user()->name }}</h4>
                <p class="text-muted small mb-0">Manage, review, and evaluate your assigned graduation projects from one central hub.</p>
            </div>
            <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill fw-medium">
                Academic Year: 2026
            </span>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-2">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 56px; height: 56px;">
                            <i class="bi bi-folder-fill fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1 fw-medium">Assigned Projects</span>
                            <h3 class="fw-bold text-dark mb-0">{{ $projectsCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-2">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 56px; height: 56px;">
                            <i class="bi bi-pen-fill fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1 fw-medium">Evaluations Done</span>
                            <h3 class="fw-bold text-dark mb-0">{{ $evaluationsCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-list-task text-success"></i> My Supervised Projects
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-start">
                        <thead class="table-light text-secondary fs-7 text-uppercase fw-semibold">
                            <tr>
                                <th class="py-3 px-4">Project Title</th>
                                <th class="py-3">Department</th>
                                <th class="py-3 text-end px-4">Management</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($projects as $project)
                                <tr>
                                    <td class="py-3 px-4 fw-semibold text-dark">{{ $project->title }}</td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-3">
                                            {{ $project->department->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-end px-4">
                                        <a href="{{ route('supervisors.projects.review', $project->id) }}" class="btn btn-sm btn-success px-3 rounded-3 shadow-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-eye"></i> Review Hub
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 text-black-50"></i>
                                        <h6 class="fw-bold text-dark">No Projects Assigned Yet</h6>
                                        <p class="small text-muted mb-0">When the admin assigns you graduation projects, they will appear here.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-supervisor-layout>