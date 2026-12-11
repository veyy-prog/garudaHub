
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Garuda Hub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --navy: #172c43;
            --blue: #285d85;
            --background: #f7f8fa;
            --white: #ffffff;
            --text: #202b38;
            --muted: #788493;
            --border: #e2e6eb;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.5px;
        }

        .brand span {
            color: var(--blue);
        }

        .nav-link {
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
        }

        .nav-link:hover {
            color: var(--navy);
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
        }

        .heading {
            margin-bottom: 27px;
        }

        .heading h1 {
            font-size: 29px;
            color: var(--navy);
            letter-spacing: -0.8px;
            margin-bottom: 9px;
        }

        .heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .login-card {
            background: white;
            border: 1px solid var(--border);
            padding: 32px;
        }

        .field {
            margin-bottom: 21px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            font-family: inherit;
            font-size: 13px;
            outline: none;
            border-radius: 2px;
        }

        input:focus {
            border-color: var(--blue);
        }

        input::placeholder {
            color: #a2abb5;
        }

        .error-box {
            background: #fff3f3;
            border: 1px solid #edcccc;
            color: #a33b3b;
            padding: 13px 16px;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .error-box ul {
            margin-left: 17px;
        }

        .btn {
            width: 100%;
            padding: 13px;
            background: var(--navy);
            border: 1px solid var(--navy);
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: var(--blue);
            border-color: var(--blue);
        }

        .register-link {
            text-align: center;
            margin-top: 23px;
            font-size: 13px;
            color: var(--muted);
        }

        .register-link a {
            color: var(--blue);
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        footer {
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 23px;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 500px) {
            .navbar {
                padding: 0 6%;
            }

            .login-card {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">GARUDA <span>HUB</span></div>

    <a href="{{ route('home') }}" class="nav-link">
        Kembali ke Beranda
    </a>
</nav>

<main>
    <div class="login-container">

        <div class="heading">
            <h1>Masuk ke akun Anda</h1>
            <p>
                Silakan masuk untuk melanjutkan aktivitas
                Anda di Garuda Hub.
            </p>
        </div>

        <div class="login-card">

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan alamat email"
                        autocomplete="email"
                        required
                        autofocus
                    >
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Masuk
                </button>
            </form>

            <div class="register-link">
                Belum memiliki akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

        </div>
    </div>
</main>

<footer>
    &copy; {{ date('Y') }} Garuda Hub. All rights reserved.
</footer>

</body>
</html>
