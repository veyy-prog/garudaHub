<!-- NIM: 252410102034 (REVIETHA NUR HIDAYAH) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Garuda Hub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263238;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            background: #173b57;
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .menu {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px #00000010;
        }

        .menu a {
            display: inline-block;
            margin: 7px 5px 7px 0;
            padding: 11px 16px;
            background: #1769aa;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .menu a:hover {
            background: #124f80;
        }

        button {
            padding: 11px 18px;
            background: #d93636;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Garuda Hub</h1>
        <h2>Dashboard</h2>

        @auth
            <p>Selamat datang, {{ Auth::user()->nama }}!</p>
            <p>Role: {{ ucfirst(Auth::user()->role) }}</p>
        @else
            <p>Platform penghubung klien dan developer.</p>
        @endauth
    </div>

    @auth

        @if (Auth::user()->role === 'klien')

            <div class="menu">
                <h3>Menu Klien</h3>
                <p>Kelola proyek dan temukan developer yang sesuai.</p>

                <a href="{{ route('projects.index') }}">Proyek Saya</a>
                <a href="{{ route('projects.create') }}">Buat Proyek Baru</a>
            </div>

        @elseif (Auth::user()->role === 'developer')

            <div class="menu">
                <h3>Menu Developer</h3>
                <p>Temukan proyek dan ajukan penawaran pekerjaan.</p>

                <a href="{{ route('projects.index') }}">Cari Proyek</a>
            </div>

        @elseif (Auth::user()->role === 'admin')

            <div class="menu">
                <h3>Menu Admin</h3>
                <p>Kelola data pengguna dan proyek Garuda Hub.</p>

                <a href="{{ route('admin.index') }}">Manajemen Pengguna & Proyek</a>
            </div>

        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @else

        <div class="menu">
            <h3>Selamat Datang di Garuda Hub</h3>
            <p>Platform yang menghubungkan klien dengan developer.</p>

            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Registrasi</a>
        </div>

    @endauth

</div>
</body>
</html>
