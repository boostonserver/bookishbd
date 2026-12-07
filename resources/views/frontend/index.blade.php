<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Book Management System') }}</title>

    @fonts

    <!-- Vite Assets -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/js/app.js'])
    @endif

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                📚 BookMS
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                Book Management System
            </h1>
            <p class="lead text-muted mb-4">
                Manage your books, authors, and inventory efficiently with a simple and powerful system.
            </p>

            <a href="{{ route('admin.login') }}" class="btn btn-primary btn-lg px-4">
                Admin Login
            </a>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5 bg-white border-top">
        <div class="container">
            <div class="row text-center">

                <div class="col-md-4 mb-4">
                    <div class="p-4 border rounded shadow-sm h-100">
                        <h5 class="fw-bold">📖 Manage Books</h5>
                        <p class="text-muted">
                            Easily add, edit, and organize your book collection.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="p-4 border rounded shadow-sm h-100">
                        <h5 class="fw-bold">👨‍💼 Author Control</h5>
                        <p class="text-muted">
                            Maintain detailed author records and relationships.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="p-4 border rounded shadow-sm h-100">
                        <h5 class="fw-bold">📊 Smart Dashboard</h5>
                        <p class="text-muted">
                            Get insights and track your inventory with ease.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <small>
                © {{ date('Y') }} Book Management System. All rights reserved.
            </small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>