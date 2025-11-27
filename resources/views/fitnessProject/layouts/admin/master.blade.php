<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
        }

        .layout-wrapper {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1f2d3d;
            color: white;
            padding: 20px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar a {
            display: block;
            color: #ffffffc7;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
            margin: 8px 0;
        }

        .sidebar a:hover {
            background: #324a5f;
        }

        /* Content */
        .main-content {
            margin-left: 260px;
            padding: 25px;
            width: calc(100% - 260px);
        }

        /* Ensure modal goes above sidebar */
        .modal {
            z-index: 20000 !important;
        }
        .modal-backdrop {
            z-index: 19900 !important;
        }
    </style>

    @yield('extra-css')
</head>

<body>

<div class="layout-wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>FitnessAdmin</h2>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.workouts.index') }}">Workouts</a>
        <a href="{{ route('admin.progress.index') }}">Progress Logs</a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="btn btn-warning w-100 mt-3">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h3 class="fw-bold">@yield('page-title')</h3>

        @yield('content')
    </div>

</div>


<!-- GLOBAL POSITION FOR ALL MODALS -->
@yield('modals')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
