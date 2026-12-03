<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Instansi - SIAP PKL</title>
</head>
<body>
    <h2>Dashboard Admin Instansi</h2>
    <p>Halo, <strong>{{ auth()->user()->name }}</strong></p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>