<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garuda Hub</title>

    <style>
        :root {
            --background: #f7f8fa;
            --surface: #ffffff;
            --text: #202833;
            --muted: #697586;
            --border: #e1e5eb;
            --primary: #244b70;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .navbar {
            min-height: 72px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: .5px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 24px;
            color: var(--muted);
            font-size: 14px;
        }

        .nav-right form {
            margin: 0;
        }

        .logout {
            padding: 9px 16px;
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            border-radius: 5px;
        }

        .logout:hover {
            background: #f1f4f7;
        }

        .container {
            width: 86%;
            max-width: 1100px;
            margin: 70px auto;
        }

        .welcome {
            margin-bottom: 40px;
        }

        .welcome h1 {
            margin: 0 0 12px;
            font-size: 34px;
            font-weight: 600;
        }

        .welcome p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .dashboard-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 30px;
        }

        .dashboard-card h2 {
            margin: 0 0 10px;
            font-size: 21px;
        }

        .dashboard-card p {
            margin: 0 0 22px;
            color: var(--muted);
            line-height: 1.6;
        }

        .action {
            display: inline-block;
            padding: 11px 18px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .action:hover {
            background: #193b5b;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 0 5%;
            }

            .nav-right {
                gap: 10px;
                font-size: 12px;
            }

            .container {
                width: 90%;
                margin: 45px auto;
            }

            .welcome h1 {
                font-size: 27px;
            }

            .dashboard-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">GARUDA HUB</a>

        <div class="nav-right">
            <span>Project Marketplace</span>

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout">Keluar</button>
                </form>
            @endauth
        </div>
    </nav>

    <main class="container">

        <section class="welcome">
            @auth
                <h1>Selamat datang, {{ Auth::user()->nama }}</h1>
                <p>Temukan peluang dan kelola proyek Anda melalui Garuda Hub.</p>
            @else
                <h1>Tempat ide bertemu dengan keahlian.</h1>
                <p>Platform untuk menghubungkan klien dengan developer.</p>
            @endauth
        </section>

        @auth

            @if(Auth::user()->role === 'klien')
                <section class="dashboard-card">
                    <h2>Dashboard Klien</h2>
                    <p>
                        Buat proyek baru, lihat penawaran dari developer,
                        dan kelola proyek yang sedang berjalan.
                    </p>
                    <a href="{{ route('projects.index') }}" class="action">
                        Lihat Proyek
                    </a>
                    <a href="{{ route('projects.create') }}" class="action">
                        Buat Proyek
                    </a>
                </section>

            @elseif(Auth::user()->role === 'developer')
                <section class="dashboard-card">
                    <h2>Dashboard Developer</h2>
                    <p>
                        Temukan proyek yang tersedia dan ajukan penawaran
                        sesuai keahlian Anda.
                    </p>
                    <a href="{{ route('projects.index') }}" class="action">
                        Cari Proyek
                    </a>
                </section>

            @elseif(Auth::user()->role === 'admin')
                <section class="dashboard-card">
                    <h2>Dashboard Admin</h2>
                    <p>
                        Kelola pengguna, proyek, dan aktivitas yang ada
                        di platform Garuda Hub.
                    </p>
                    <a href="{{ route('admin.index') }}" class="action">
                        Buka Dashboard Admin
                    </a>
                </section>
            @endif

        @else

            <section class="dashboard-card">
                <h2>Mulai gunakan Garuda Hub</h2>
                <p>
                    Masuk atau daftar untuk mulai membuat proyek,
                    mencari pekerjaan, dan bekerja sama dengan pengguna lain.
                </p>
                <a href="{{ route('login') }}" class="action">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="action">
                    Daftar
                </a>
            </section>

        @endauth

    </main>

</body>
</html>
