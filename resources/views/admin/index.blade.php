<!-- NIM: 252410102034 (REVIETHA NUR HIDAYAH) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin - Garuda Hub</title>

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
            --surface: #fff;
            --text: #202b38;
            --muted: #788493;
            --border: #e6e9ed;
        }

        body {
            font-family: Inter, -apple-system, BlinkMacSystemFont,
                "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
        }

        .navbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 7%;
        }

        .brand {
            font-size: 21px;
            font-weight: 750;
            letter-spacing: -0.7px;
            color: var(--navy);
        }

        .brand span {
            color: var(--blue);
        }

        .nav-link {
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
        }

        .container {
            width: 86%;
            max-width: 1150px;
            margin: 45px auto;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 22px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 29px;
            letter-spacing: -1px;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 14px;
        }

        .notice {
            padding: 13px 16px;
            background: #edf7f0;
            border: 1px solid #cce8d3;
            color: #246b3b;
            margin-bottom: 20px;
            font-size: 13px;
            border-radius: 5px;
        }

        .notice-error {
            background: #fdf0f0;
            border-color: #f2cccc;
            color: #a12d2d;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            padding: 22px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            font-size: 27px;
            color: var(--navy);
            font-weight: 650;
        }

        .section {
            background: white;
            border: 1px solid var(--border);
            margin-bottom: 25px;
        }

        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .section-header h2 {
            font-size: 17px;
            color: var(--navy);
        }

        .section-header p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            background: #fafbfc;
            color: #687789;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 650;
            text-align: left;
            padding: 14px 20px;
        }

        td {
            padding: 15px 20px;
            border-top: 1px solid #edf0f3;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 3px;
            font-size: 11px;
            background: #edf3f8;
            color: #285d85;
        }

        .role-select {
            padding: 7px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 12px;
            background: white;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--navy);
            color: white;
        }

        .btn-primary:hover {
            background: var(--blue);
        }

        .btn-danger {
            background: #fff;
            border: 1px solid #e6caca;
            color: #a13b3b;
        }

        .btn-danger:hover {
            background: #fff2f2;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        footer {
            text-align: center;
            padding: 25px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .container {
                width: 92%;
                margin: 30px auto;
            }

            .statistics {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 0 5%;
            }

            .page-header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">GARUDA <span>HUB</span></div>
    <a href="{{ route('home') }}" class="nav-link">Kembali ke Beranda</a>
</nav>

<main class="container">

    <div class="breadcrumb">
        Home / Administration
    </div>

    <header class="page-header">
        <h1>Manajemen Platform</h1>
        <p>
            Kelola pengguna dan proyek yang terdaftar
            di platform Garuda Hub.
        </p>
    </header>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="notice notice-error">{{ session('error') }}</div>
    @endif

    <section class="statistics">

        <div class="stat-card">
            <p>Total Pengguna</p>
            <h2>{{ $users->count() }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Proyek</p>
            <h2>{{ $projects->count() }}</h2>
        </div>

        <div class="stat-card">
            <p>Proyek Terbuka</p>
            <h2>{{ $projects->where('status', 'terbuka')->count() }}</h2>
        </div>

    </section>

    <section class="section">

        <div class="section-header">
            <h2>Data Pengguna</h2>
            <p>Informasi dan pengaturan hak akses pengguna.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Ubah Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->nama }}</td>
                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="status">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                @if ($user->role !== 'admin')
                                    <form
                                        action="{{ route('admin.users.updateRole', $user) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="role" class="role-select">
                                            <option value="klien"
                                                {{ $user->role === 'klien' ? 'selected' : '' }}>
                                                Klien
                                            </option>

                                            <option value="developer"
                                                {{ $user->role === 'developer' ? 'selected' : '' }}>
                                                Developer
                                            </option>
                                        </select>

                                        <button class="btn btn-primary" type="submit">
                                            Simpan
                                        </button>
                                    </form>
                                @else
                                    <span class="status">Administrator</span>
                                @endif
                            </td>

                            <td>
                                @if ($user->role !== 'admin')
                                    <form
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <section class="section">

        <div class="section-header">
            <h2>Data Proyek</h2>
            <p>Daftar seluruh proyek yang terdaftar di Garuda Hub.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Judul Proyek</th>
                        <th>Klien</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>{{ $project->judul }}</td>
                            <td>{{ $project->client->nama }}</td>
                            <td>{{ $project->kategori }}</td>

                            <td>
                                <span class="status">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.projects.destroy', $project) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus proyek ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada proyek terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</main>

<footer>
    &copy; {{ date('Y') }} Garuda Hub. All rights reserved.
</footer>

</body>
</html>
