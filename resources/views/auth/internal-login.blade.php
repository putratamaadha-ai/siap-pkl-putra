<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Internal - SIAP PKL</title>
</head>
<body>
    <h2>Login Internal SIAP PKL</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.internal.submit') }}">
        @csrf
        <div>
            <label for="username">Username</label><br>
            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus>
        </div>
        <br>
        <div>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" required>
        </div>
        <br>
        <div>
            <label>
                <input type="checkbox" name="remember"> Ingat saya
            </label>
        </div>
        <br>
        <button type="submit">Masuk</button>
    </form>
        <hr>
        <p>Peserta PKL?</p>
        <a href="{{ route('auth.google') }}">Masuk dengan Google</a>
</body>
</html>