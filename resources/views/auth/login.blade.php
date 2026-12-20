
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BENGKELKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: #e8f0eb;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(23, 59, 42, .12);
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo img {
            width: 115px;
            height: 100px;
            object-fit: contain;
        }

        .logo h2 {
            color: #173b2a;
            font-size: 23px;
            font-weight: 800;
            margin: 8px 0 3px;
        }

        .logo p {
            color: #777;
            font-size: 12px;
            margin: 0;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h3 {
            color: #173b2a;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .welcome p {
            color: #888;
            font-size: 12px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #16834a;
            box-shadow: 0 0 0 3px rgba(22, 131, 74, .1);
        }

        .error {
            color: #dc3545;
            font-size: 11px;
            margin-top: 5px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #666;
            margin-bottom: 22px;
        }

        .remember input {
            accent-color: #16834a;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            background: #16834a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            background: #116638;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 11px;
            color: #999;
        }
    </style>
</head>
<body>

    <div class="login-container">

        <div class="logo">
            <img src="{{ asset('images/logo-bengkelku.png') }}" alt="Logo BENGKELKU">
            <h2>BENGKELKU</h2>
            <p>Sistem Informasi Manajemen Bengkel Motor</p>
        </div>

        <div class="welcome">
            <h3>Selamat Datang!</h3>
            <p>Silakan login untuk masuk ke sistem.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                    autofocus
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="remember">
                Ingat saya
            </label>

            <button type="submit" class="login-button">
                <i class="fas fa-sign-in-alt"></i>
                Masuk ke Sistem
            </button>
        </form>

        <div class="footer">
            &copy; {{ date('Y') }} BENGKELKU. All Rights Reserved.
        </div>

    </div>

</body>
</html>
