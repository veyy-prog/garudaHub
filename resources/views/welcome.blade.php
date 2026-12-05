
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Garuda Hub</title>
</head>
<body>
    <h1>Garuda Hub</h1>
    <h2>Dashboard</h2>

    @auth
        <p>Selamat datang, {{ Auth::user()->nama }}!</p>
        <p>Role: {{ ucfirst(Auth::user()->role) }}</p>

        @if (Auth::user()->role === 'klien')
            <h3>Menu Klien</h3>
            <ul>
                <li><a href="{{ route('projects.index') }}">Proyek Saya</a></li>
                <li><a href="{{ route('projects.create') }}">Buat Proyek Baru</a></li>
            </ul>

        @elseif (Auth::user()->role === 'developer')
            <h3>Menu Developer</h3>
            <ul>
                <li><a href="{{ route('projects.index') }}">Cari Proyek</a></li>
            </ul>

        @elseif (Auth::user()->role === 'admin')
            <h3>Menu Admin</h3>
            <ul>
                <li>Manajemen Pengguna (segera tersedia)</li>
                <li>Manajemen Proyek (segera tersedia)</li>
            </ul>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @else
        <p>Selamat datang di Garuda Hub.</p>
        <a href="{{ route('login') }}">Login</a>
        |
        <a href="{{ route('register') }}">Registrasi</a>
    @endauth
</body>
</html>
