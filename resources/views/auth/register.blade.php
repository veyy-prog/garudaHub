
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Garuda Hub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f5f7fa;
            color: #172b4d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .register-container {
            width: 100%;
            max-width: 460px;
        }

        .brand {
            text-align: center;
            margin-bottom: 24px;
        }

        .brand a {
            color: #173b70;
            font-size: 23px;
            font-weight: 750;
            letter-spacing: -0.7px;
            text-decoration: none;
        }

        .brand p {
            color: #64748b;
            font-size: 14px;
            margin-top: 7px;
        }

        .register-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 32px;
        }

        h1 {
            font-size: 23px;
            margin-bottom: 8px;
            color: #172b4d;
        }

        .subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 26px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            color: #172b4d;
            background: #fff;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #245b9e;
            box-shadow: 0 0 0 3px rgba(36, 91, 158, 0.1);
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .error-list {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 6px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .error-list ul {
            padding-left: 18px;
        }

        .submit-button {
            width: 100%;
            border: none;
            border-radius: 6px;
            padding: 13px;
            background: #173b70;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 5px;
        }

        .submit-button:hover {
            background: #102d57;
        }

        .login-link {
            text-align: center;
            font-size: 13px;
            color: #64748b;
            margin-top: 22px;
        }

        .login-link a {
            color: #245b9e;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>

<div class="register-container">

    <div class="brand">
        <a href="/">GARUDA HUB</a>
        <p>Buat akun untuk mulai menggunakan Garuda Hub</p>
    </div>

    <div class="register-card">
        <h1>Daftar Akun</h1>
        <p class="subtitle">
            Lengkapi informasi berikut untuk membuat akun baru.
        </p>

        @if ($errors->any())
            <div class="error-list">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role">Daftar Sebagai</label>
                <select id="role" name="role" required>
                    <option value="">Pilih jenis akun</option>
                    <option value="klien" {{ old('role') == 'klien' ? 'selected' : '' }}>
                        Klien
                    </option>
                    <option value="developer" {{ old('role') == 'developer' ? 'selected' : '' }}>
                        Developer
                    </option>
                </select>
                @error('role')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="submit-button">
                Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ url('/login') }}">Masuk di sini</a>
        </div>
    </div>

</div>

</body>
</html>
