<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; margin: 0; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; padding: 48px; min-height: 100vh; box-sizing: border-box; }
        h1 { color: #1a2b4a; margin: 0 0 8px; }
        .sub { color: #6b7a90; margin-bottom: 24px; }
        .error { background: #fff0f0; border: 1px solid #f3c6c6; color: #b42318; border-radius: 8px; padding: 14px 20px; margin-bottom: 24px; }
        .error ul { margin: 0; padding-left: 20px; }
        label { display: block; font-weight: bold; color: #2d3748; margin: 18px 0 8px; }
        input, select { width: 100%; box-sizing: border-box; padding: 16px 20px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 16px; }
        button { margin-top: 28px; width: 100%; padding: 16px; background: #2563eb; color: #fff; border: 0; border-radius: 8px; font-size: 16px; cursor: pointer; }
    </style>
</head>
<body>
<div class="card">
    <h1>Daftar Akun Disini</h1>
    <p class="sub">Lengkapi informasi berikut untuk membuat akun baru.</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>

        <label for="email">Alamat Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="role">Daftar Sebagai</label>
        <select id="role" name="role" required>
            <option value="klien" {{ old('role') == 'klien' ? 'selected' : '' }}>Klien</option>
            <option value="developer" {{ old('role') == 'developer' ? 'selected' : '' }}>Developer</option>
        </select>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>

        <button type="submit">Daftar</button>
    </form>
</div>
</body>
</html>