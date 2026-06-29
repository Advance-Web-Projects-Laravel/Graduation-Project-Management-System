<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Graduation Project Management System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .hero-section {
            min-height: calc(100vh - 76px);
            display: flex;
            align-items: center;
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.5rem;
        }
    </style>
</head>
<body class="bg-light text-dark">

    <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                🎓 GPMS
            </a>
            
            <div class="ms-auto">
                @if (Route::has('login'))
                    <div class="d-flex gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary px-4">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary px-4 me-2">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-secondary px-4">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <section class="hero-section py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 text-start">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3 fw-semibold">
                        Version 1.0 — Powered by Laravel & Bootstrap
                    </span>
                    <h1 class="display-4 fw-bold lh-sm mb-3">
                        Graduation Project <br><span class="text-primary">Management System</span>
                    </h1>
                    <p class="lead text-muted mb-4">
                        A centralized platform designed to streamline collaboration between students, academic supervisors, and administrators. Manage documentation, file uploads, and tracking with ease.
                    </p>
                    <div class="d-flex gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg px-4 shadow">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 shadow">
                                Get Started
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="card h-100 border-0 shadow-sm p-3">
                                <div class="card-body">
                                    <div class="feature-icon bg-primary-subtle text-primary mb-3">👨‍🎓</div>
                                    <h5 class="fw-bold mb-2">Student Panel</h5>
                                    <p class="text-muted small mb-0">Upload project documents, track evaluation phases, and receive instant supervisor feedback.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="card h-100 border-0 shadow-sm p-3">
                                <div class="card-body">
                                    <div class="feature-icon bg-success-subtle text-success mb-3">👨‍🏫</div>
                                    <h5 class="fw-bold mb-2">Supervisors</h5>
                                    <p class="text-muted small mb-0">Review student submissions, provide grading, and guide project milestones efficiently.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card h-100 border-0 shadow-sm p-3">
                                <div class="card-body">
                                    <div class="feature-icon bg-warning-subtle text-warning mb-3">⚙️</div>
                                    <h5 class="fw-bold mb-2">Administration</h5>
                                    <p class="text-muted small mb-0">Assign committees, manage defense schedules, and oversee system metrics.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card h-100 border-0 shadow-sm p-3">
                                <div class="card-body">
                                    <div class="feature-icon bg-danger-subtle text-danger mb-3">📁</div>
                                    <h5 class="fw-bold mb-2">File Control</h5>
                                    <p class="text-muted small mb-0">Secure and responsive upload mechanisms for PDFs, Docs, and source code repositories.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-top py-4 text-center mt-auto">
        <div class="container text-muted small">
            &copy; 2026 {{ config('app.name', 'GPMS') }}. All rights reserved. Built with passion for academia.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>