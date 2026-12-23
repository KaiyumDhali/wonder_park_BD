<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/plugins/global/plugins.bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.bundle.css') }}">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach (['dashboard' => 'Dashboard', 'profile' => 'Profile', 'attendance' => 'Attendance', 'payslips' => 'Payslip', 'leaves' => 'Leave', 'ledger' => 'Ledger'] as $route => $label)
            <a class="btn btn-sm {{ request()->routeIs('my.'.$route) ? 'btn-primary' : 'btn-light-primary' }}" href="{{ route('my.'.$route) }}">{{ $label }}</a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}" class="ms-auto">@csrf <button class="btn btn-sm btn-light-danger">Logout</button></form>
    </div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card"><div class="card-body table-responsive">@yield('content')</div></div>
</div>
</body>
</html>
