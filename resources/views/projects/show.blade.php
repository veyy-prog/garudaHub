
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Proyek - Garuda Hub</title>
</head>
<body>
    <h1>Detail Proyek</h1>

    <a href="{{ route('projects.index') }}">Kembali ke Daftar Proyek</a>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <hr>

    <h2>{{ $project->judul }}</h2>

    <p><strong>Klien:</strong> {{ $project->client->nama }}</p>
    <p><strong>Deskripsi:</strong> {{ $project->deskripsi }}</p>
    <p><strong>Kategori:</strong> {{ $project->kategori }}</p>

    <p><strong>Budget:</strong>
        Rp{{ number_format($project->budget_min, 0, ',', '.') }}
        - Rp{{ number_format($project->budget_max, 0, ',', '.') }}
    </p>

    <p><strong>Batas Lelang:</strong>
        {{ $project->batas_lelang->format('d-m-Y') }}
    </p>

    <p><strong>Status:</strong> {{ $project->status }}</p>

    <hr>

    {{-- DAFTAR PENAWARAN KHUSUS KLIEN PEMILIK PROYEK --}}
    @if (
        Auth::user()->role === 'klien' &&
        $project->client_id === Auth::id()
    )

        <h3>Daftar Penawaran</h3>

        @forelse ($project->bids as $bid)

            <div>
                <p><strong>Developer:</strong> {{ $bid->developer->nama }}</p>

                <p><strong>Harga:</strong>
                    Rp{{ number_format($bid->harga, 0, ',', '.') }}
                </p>

                <p><strong>Durasi:</strong> {{ $bid->durasi }} hari</p>

                <p><strong>Proposal:</strong> {{ $bid->proposal }}</p>

                @if ($bid->is_winner)
                    <p><strong>Status:</strong> Terpilih</p>
                @endif

                {{-- PILIH DEVELOPER --}}
                @if ($project->status === 'terbuka')
                    <form action="{{ route('bids.winner', [$project, $bid]) }}" method="POST">
                        @csrf
                        <button type="submit">Pilih Developer Ini</button>
                    </form>
                @endif
            </div>

            <hr>

        @empty
            <p>Belum ada penawaran untuk proyek ini.</p>
        @endforelse

    @endif

    {{-- FORM PENGAJUAN PENAWARAN KHUSUS DEVELOPER --}}
    @if (
        Auth::user()->role === 'developer' &&
        $project->status === 'terbuka' &&
        $project->batas_lelang >= today()
    )

        <h3>Ajukan Penawaran</h3>

        <form action="{{ route('bids.store', $project) }}" method="POST">
            @csrf

            <div>
                <label>Harga Penawaran (Rp)</label>
                <input
                    type="number"
                    name="harga"
                    min="1"
                    value="{{ old('harga') }}"
                    required
                >
            </div>

            <br>

            <div>
                <label>Durasi Pengerjaan (hari)</label>
                <input
                    type="number"
                    name="durasi"
                    min="1"
                    value="{{ old('durasi') }}"
                    required
                >
            </div>

            <br>

            <div>
                <label>Proposal</label>
                <textarea name="proposal" required>{{ old('proposal') }}</textarea>
            </div>

            <br>

            <button type="submit">Kirim Penawaran</button>
        </form>

    @endif

</body>
</html>
