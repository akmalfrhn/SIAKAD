<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SIAKAD') }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #16a085;
            --light-bg: #ecf0f1;
            --border-color: #bdc3c7;
        }
        
        body {
            background: var(--light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            margin: 0 0.3rem;
            padding: 0.5rem 1rem !important;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white !important;
            transform: translateY(-2px);
        }
        
        main {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background: var(--primary-color);
            color: white;
            font-weight: 600;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
        }
        
        .btn-primary {
            background: var(--accent-color);
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #138d75;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(22,160,133,0.3);
        }
        
        .btn-warning {
            background: #f39c12;
            border: none;
            color: white;
            border-radius: 6px;
        }
        
        .btn-warning:hover {
            background: #e67e22;
            color: white;
        }
        
        .btn-danger {
            background: #e74c3c;
            border: none;
            border-radius: 6px;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table thead {
            background: var(--secondary-color);
            color: white;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        
        footer {
            background: var(--primary-color);
            color: white;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }
        
        .badge {
            padding: 0.4rem 0.8rem;
            font-weight: 500;
            border-radius: 6px;
        }
        
        .nav-tabs .nav-link {
            color: var(--primary-color) !important;
            border: none;
            border-bottom: 3px solid transparent;
            background: none;
            margin: 0;
            border-radius: 0;
        }
        
        .nav-tabs .nav-link:hover {
            border-bottom-color: var(--accent-color);
            background: none;
            transform: none;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--accent-color) !important;
            border-bottom-color: var(--accent-color);
            background: none;
        }

        @media (max-width: 768px) {
            .navbar-nav {
                margin-top: 1rem;
            }
            
            .nav-link {
                margin: 0.2rem 0;
            }
        }
    </style>

@stack('head')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                SIAKAD System
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    @if(session('role'))
                        @if(session('role') === 'admin')
                            <li class="nav-item"><a class="nav-link" href="/home">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.courses.index') }}">Courses</a></li>
                            <li class="nav-item"><a class="nav-link" href="/logout">Logout</a></li>
                        @elseif(session('role') === 'student')
                            <li class="nav-item"><a class="nav-link" href="/home">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.courses.index') }}">Courses</a></li>
                            <li class="nav-item"><a class="nav-link" href="/me">Profile</a></li>
                            <li class="nav-item"><a class="nav-link" href="/logout">Logout</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @yield('content')
    </main>

    <footer class="text-center">
        <div class="container">
            &copy; {{ date('Y') }} SIAKAD System. All rights reserved.
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Alert dari session (success/error)
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}'
            });
        @endif

        // Konfirmasi delete
        document.addEventListener("DOMContentLoaded", function() {
            const deleteForms = document.querySelectorAll('.form-delete');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin ingin hapus?',
                        text: "Data ini tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
