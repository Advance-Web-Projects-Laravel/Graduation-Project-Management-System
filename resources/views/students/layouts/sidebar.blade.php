<div class="bg-dark text-white p-3 vh-100" style="width:250px;">

    <h4 class="text-center mb-4">
        Student Panel
    </h4>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="{{ route('students.dashboard') }}"
               class="nav-link text-white">
                🏠 Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('students.files') }}"
               class="nav-link text-white">
                📁 My Files
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('students.files.create') }}"
               class="nav-link text-white">
                ⬆ Upload File
            </a>
        </li>

        <li class="nav-item mt-4">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="btn btn-danger w-100">

                    Logout

                </button>

            </form>

        </li>

    </ul>

</div>
