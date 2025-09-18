<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title','POS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="p-4">
<div class="container">
    <nav class="mb-3">
        <a href="{{ route('pos.index') }}" class="btn btn-sm btn-primary">POS</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary">Admin</a>
    </nav>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
