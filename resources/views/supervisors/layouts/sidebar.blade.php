<div class="bg-dark text-white p-3 d-flex flex-column shadow" style="width: 260px; min-width: 260px; min-height: 100vh;">
    <div class="py-3 mb-4 text-center border-bottom border-secondary">
        <h5 class="text-success fw-bold mb-0 text-uppercase tracking-wide">
            <i class="bi bi-mortarboard-fill me-2"></i>GPMS System
        </h5>
    </div>
    
    <ul class="nav nav-pills flex-column gap-2">
        <li class="nav-item">
            <a href="{{ route('supervisors.dashboard') }}" class="nav-link text-white active bg-success d-flex align-items-center gap-3 py-2.5 px-3 rounded-3 shadow-sm fw-medium">
                <i class="bi bi-speedometer2 fs-5"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link link-light text-white-50 d-flex align-items-center gap-3 py-2.5 px-3 rounded-3 fw-medium">
                <i class="bi bi-folder2-open fs-5"></i> My Projects
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link link-light text-white-50 d-flex align-items-center gap-3 py-2.5 px-3 rounded-3 fw-medium">
                <i class="bi bi-clipboard-check fs-5"></i> Evaluations
            </a>
        </li>
    </ul>

    <div class="pt-3 mt-4 border-top border-secondary">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2 py-2 rounded-3 btn-sm fw-semibold">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>