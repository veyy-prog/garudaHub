
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Proyek - Garuda Hub</title>
</head>
<body>
    <h1>Buat Proyek Baru</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('projects.store') }}">
        @csrf

        <label>Judul Proyek</label><br>
        <input type="text" name="judul" value="{{ old('judul') }}" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>
        <br><br>

        <label>Kategori</label><br>
        <input type="text" name="kategori" value="{{ old('kategori') }}" required>
        <br><br>

        <label>Budget Minimum</label><br>
        <input type="number" name="budget_min" value="{{ old('budget_min') }}" min="0" required>
        <br><br>

        <label>Budget Maksimum</label><br>
        <input type="number" name="budget_max" value="{{ old('budget_max') }}" min="0" required>
        <br><br>

        <label>Batas Lelang</label><br>
        <input type="date" name="batas_lelang" value="{{ old('batas_lelang') }}" required>
        <br><br>

        <button type="submit">Simpan Proyek</button>
    </form>

    <p><a href="{{ route('projects.index') }}">Kembali ke Daftar Proyek</a></p>
</body>
</html>
