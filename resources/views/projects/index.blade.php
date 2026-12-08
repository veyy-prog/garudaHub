
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Proyek - Garuda Hub</title>
</head>
<body>
    <h1>Daftar Proyek Garuda Hub</h1>

    @if (auth()->user()->role === 'klien')
    <p>
        <a href="{{ route('projects.create') }}">+ Buat Proyek Baru</a>
    </p>
@endif
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse ($projects as $project)
        <article>
            <h2>{{ $project->judul }}</h2>
            <a href="{{ route('projects.show', $project) }}">Lihat Detail</a>

            <p>{{ $project->deskripsi }}</p>
            <p>Kategori: {{ $project->kategori }}</p>
            <p>
                Budget: Rp{{ number_format($project->budget_min, 0, ',', '.') }}
                - Rp{{ number_format($project->budget_max, 0, ',', '.') }}
            </p>
            <p>Batas lelang: {{ $project->batas_lelang->format('d-m-Y') }}</p>
            <p>Status: {{ $project->status }}</p>
            <p>Klien: {{ $project->client->nama }}</p>
        </article>

        <hr>
    @empty
        <p>Belum ada proyek yang tersedia.</p>
    @endforelse

    <p><a href="{{ route('home') }}">Kembali ke Beranda</a></p>
</body>
</html>
