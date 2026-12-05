
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin - Garuda Hub</title>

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
            max-width: 1150px;
            margin: auto;
        }

        .header {
            background: #173b57;
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin-top: 0;
        }

        .section {
            background: white;
            padding: 22px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000010;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eaf0f5;
        }

        select, button {
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            cursor: pointer;
            color: white;
            border: none;
        }

        .btn-update {
            background: #1769aa;
        }

        .btn-delete {
            background: #d93636;
        }

        .btn-back {
            display: inline-block;
            padding: 11px 16px;
            background: #173b57;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #d9f2df;
            color: #17652b;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
        }

        .empty {
            text-align: center;
            color: #777;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, {{ Auth::user()->nama }}!</p>
        <p>Kelola pengguna dan proyek Garuda Hub melalui halaman ini.</p>
    </div>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- MANAJEMEN PENGGUNA -->
    <div class="section">
        <h2>Manajemen Pengguna</h2>
        <p>Kelola akun dan hak akses pengguna Garuda Hub.</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td>
                            @if ($user->id === Auth::id())
                                <strong>Akun Anda</strong>
                            @else
                                <div class="actions">
                                    <form action="{{ route('admin.users.updateRole', $user) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <select name="role" required>
                                            <option value="klien" {{ $user->role === 'klien' ? 'selected' : '' }}>
                                                Klien
                                            </option>
                                            <option value="developer" {{ $user->role === 'developer' ? 'selected' : '' }}>
                                                Developer
                                            </option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>
                                                Admin
                                            </option>
                                        </select>

                                        <button type="submit" class="btn-update">
                                            Ubah Role
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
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

    <!-- MANAJEMEN PROYEK -->
    <div class="section">
        <h2>Manajemen Proyek</h2>
        <p>Kelola seluruh proyek yang terdaftar di Garuda Hub.</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Proyek</th>
                    <th>Status</th>
                    <th>Klien</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td>{{ $project->id }}</td>
                        <td>{{ $project->judul }}</td>
                        <td>{{ $project->status }}</td>
                        <td>{{ $project->client->nama ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('projects.show', $project) }}">
                                    Lihat
                                </a>

                                <form action="{{ route('admin.projects.destroy', $project) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus proyek ini beserta semua penawarannya?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada proyek.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('home') }}" class="btn-back">
        Kembali ke Dashboard
    </a>

</div>
</body>
</html>
