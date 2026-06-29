<div class="text-white">

    <div class="text-center py-4 border-bottom">
        <h4>GPMS</h4>
        <small>Graduation Project</small>
    </div>

    <div class="list-group list-group-flush">

        {{-- Admin --}}
        @if(Auth::user()->role == 'admin')

            <a href="{{ route('dashboard') }}"
                class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <a href="{{ route('projects.index') }}"
                class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                <i class="bi bi-folder"></i>
                Projects
            </a>

            <a href="{{ route('departments.index') }}"
                class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                <i class="bi bi-building"></i>
                Departments
            </a>

            <a href="{{ route('students.index') }}"
                class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                <i class="bi bi-people"></i>
                Students
            </a>

            <a href="{{ route('supervisors.index') }}"
                class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                <i class="bi bi-person-workspace"></i>
                Supervisors
            </a>

        @endif

        {{-- Student --}}
        @if(Auth::user()->role == 'student')

            <a href="{{ route('students.dashboard') }}"
                class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

        @endif

        {{-- Supervisor --}}
        @if(Auth::user()->role == 'supervisor')

            <a href="{{ route('supervisors.dashboard') }}"
                class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

        @endif

    </div>

</div>
