<nav class="navbar navbar-expand navbar-light bg-white shadow-sm py-3 px-4 border-bottom">
    <div class="container-fluid p-0">
        <span class="navbar-text fw-semibold text-secondary d-flex align-items-center gap-2">
            <i class="bi bi-shield-lock-fill text-success"></i> Supervisor Portal
        </span>
        
        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <h6 class="fw-bold text-dark mb-0 fs-6">{{ Auth::user()->name }}</h6>
                <small class="text-muted fs-7">Academic Supervisor</small>
            </div>
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm fs-5" style="width: 40px; height: 40px;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        </div>
    </div>
</nav>