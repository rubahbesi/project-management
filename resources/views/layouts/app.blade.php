<!DOCTYPE html>
<html>
<head>
    <title>Project & Task Manager</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- <script src="https://unpkg.com/htmx.org@1.9.1" defer></script> --}}
</head>
<body class="" style="background: radial-gradient(circle,rgba(255, 255, 255, 1) 0%, rgba(232, 232, 232, 1) 50%, rgba(222, 222, 222, 1) 100%);">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top z-5">
        <div class="container-fluid mx-0">
            <a class="navbar-brand fw-bold" href="#">Project & Task Manager</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projects.index') }}">All Projects</a>
                    </li>
                    <li class="nav-item d-none">
                        <a class="nav-link" href="{{ route('tasks.index') }}">Task</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reports.index') }}">Report</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid my-4 px-3 px-md-4 min-vh-100">
    @yield('content')
    </div>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>