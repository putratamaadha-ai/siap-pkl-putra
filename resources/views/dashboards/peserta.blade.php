<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Peserta' }} - SIAP PKL</title>
</head>
<body>
    <h2>{{ $title ?? 'Dashboard Peserta' }}</h2>
    <p>Halo, <strong>{{ auth()->user()->name }}</strong> (Role: <strong>{{ auth()->user()->role }}</strong>)</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>