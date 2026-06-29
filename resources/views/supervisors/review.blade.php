<x-supervisor-layout>
    <div class="container-fluid p-0">
        
        <div class="mb-4">
            <a href="{{ route('supervisors.dashboard') }}" class="btn btn-sm btn-light border rounded-3 mb-2">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
            <h3 class="fw-bold text-dark mt-2">🔎 Project Review Hub</h3>
            <p class="text-muted">Review students work, download assets, and submit final evaluations.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-body p-4">
                        <span class="badge bg-success-subtle text-success mb-2 px-2.5 py-1.5 rounded-3 fs-7">Project Details</span>
                        <h4 class="fw-bold text-dark mb-2">{{ $project->title }}</h4>
                        <p class="text-secondary mb-0">Department: <strong class="text-dark">{{ $project->department->name ?? 'N/A' }}</strong></p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-people-fill text-success me-2"></i> Group Members</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            @forelse($project->students as $student)
                                <div class="col-12 col-sm-6">
                                    <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3">
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="fw-semibold text-dark mb-0 fs-6">{{ $student->name }}</p>
                                            <small class="text-muted">Student ID: {{ $student->id }}</small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-muted text-center py-2">No students linked to this project.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-file-earmark-arrow-up-fill text-success me-2"></i> Shared Submissions & Files</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-start">
                                <thead class="table-light fs-7 text-uppercase text-secondary">
                                    <tr>
                                        <th class="py-3 px-4">File Name</th>
                                        <th class="py-3 text-end px-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- ملاحظة: هنا نستعرض الملفات المرفوعة من الطلاب --}}
                                    @forelse($project->files as $file)
                                        <tr>
                                            <td class="py-3 px-4 fw-medium text-dark">
                                                <i class="bi bi-file-pdf text-danger me-2 fs-5"></i>{{ $file->file_path ?? 'Document Name' }}
                                            </td>
                                            <td class="py-3 text-end px-4">
                                                {{-- يمكن تغيير الرابط لاحقاً لمسار التحميل الحقيقي الخاص بـ storage --}}
                                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success px-3 rounded-3">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center py-4 text-muted">
                                                <i class="bi bi-folder-x fs-2 text-black-50 d-block mb-1"></i>
                                                <small>No files uploaded by the students yet.</small>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-12 col-lg-4">
                
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-success me-2"></i> Grade Evaluation</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('supervisors.projects.evaluate', $project->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="score" class="form-label small fw-bold text-secondary">Project Score (Max 100)</label>
                                <input type="number" name="score" id="score" class="form-control rounded-3" placeholder="e.g. 85" min="0" max="100" required>
                            </div>
                            <div class="mb-3">
                                <label for="comments" class="form-label small fw-bold text-secondary">Feedback & Comments</label>
                                <textarea name="comments" id="comments" rows="4" class="form-control rounded-3" placeholder="Write academic feedback..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 rounded-3 py-2 shadow-sm fw-medium">
                                <i class="bi bi-send-check"></i> Submit Evaluation
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-journal-text text-secondary me-2"></i> Evaluation History</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            @forelse($evaluations as $eval)
                                <div class="border-bottom pb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-success fs-5">{{ $eval->score }} / 100</span>
                                        <small class="text-muted">{{ $eval->created_at->format('M d, Y') }}</small>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $eval->comments ?? 'No comments provided.' }}</p>
                                </div>
                            @empty
                                <p class="text-muted text-center small mb-0 py-2">No previous evaluations for this project.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</x-supervisor-layout>