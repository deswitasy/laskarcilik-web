<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LaskarCilik</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<div class="login-container">
    <div class="kiri-section">
        <h1>SELAMAT<br><span>DATANG!</span></h1>
    </div>

    <div class="kanan-section">
        <div class="login-kanan">
            <h2 class="brand">LaskarCilik</h2>

            <form id="loginForm" method="POST" action="{{ route('login.post') }}">
                @csrf

                <label for="username">USERNAME</label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    placeholder="Enter your Username"
                    required
                >

                <label for="password">PASSWORD</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Enter your Password"
                    required
                >

                <button type="submit" id="loginBtn">Login</button>
            </form>

            {{-- Error message --}}
            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- JS --}}
<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
