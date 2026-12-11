<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Proyek - Garuda Hub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fa;
            color: #202833;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        :root {
            --primary: #244b70;
            --muted: #697586;
            --border: #e1e5eb;
            --surface: #ffffff;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: var(--primary);
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
        }

        .navbar a:last-child {
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 28px;
            margin: 0 0 5px;
        }

        .page-title p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
        }

        .notice {
            padding: 13px 17px;
            margin-bottom: 18px;
            border-radius: 6px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .errors {
            background: #fff1f2;
            color: #9f1239;
            padding: 15px 35px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 27px;
            margin-bottom: 22px;
        }

        .project-title {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .project-title h2 {
            margin: 0;
            font-size: 23px;
        }

        .status {
            padding: 5px 11px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .status.closed {
            background: #e5e7eb;
            color: #4b5563;
        }

        .project-description {
            color: #4b5563;
            font-size: 14px;
            white-space: pre-line;
            margin-bottom: 22px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
            border-top: 1px solid var(--border);
            padding-top: 20px;
        }

        .detail-item small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .detail-item strong {
            font-size: 14px;
            font-weight: 600;
        }

        .section-heading {
            font-size: 19px;
            margin: 0 0 20px;
        }

        .bid-card {
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .bid-card:last-child {
            margin-bottom: 0;
        }

        .bid-header {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin-bottom: 15px;
        }

        .bid-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .winner {
            background: #dcfce7;
            color: #166534;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .bid-info p {
            font-size: 14px;
            color: #4b5563;
            margin: 8px 0;
        }

        .proposal {
            background: #f8fafc;
            border: 1px solid #edf0f3;
            padding: 13px;
            border-radius: 5px;
            font-size: 14px;
            white-space: pre-line;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .button {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .button:hover {
            background: #193b5b;
        }

        .empty {
            color: var(--muted);
            font-size: 14px;
            padding: 15px 0;
        }

        .rating-result {
            padding: 15px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 6px;
        }

        .rating-result p {
            margin: 5px 0;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .panel {
                padding: 20px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .project-title {
                flex-direction: column;
            }

            .bid-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('home') }}" class="brand">GARUDA HUB</a>
    <a href="{{ route('projects.index') }}">Daftar Proyek</a>
</nav>

<main class="container">

    <a href="{{ route('projects.index') }}" class="back">
        &larr; Kembali ke Daftar Proyek
    </a>

    <div class="page-title">
        <h1>Detail Proyek</h1>
        <p>Informasi proyek dan aktivitas penawaran.</p>
    </div>

    @if (session('success'))
        <div class="notice success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="notice error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI PROYEK --}}

    <section class="panel">

        <div class="project-title">
            <h2>{{ $project->judul }}</h2>

            <span class="status {{ $project->status === 'ditutup' ? 'closed' : '' }}">
                {{ ucfirst($project->status) }}
            </span>
        </div>

        <p class="project-description">
            {{ $project->deskripsi }}
        </p>

        <div class="details">

            <div class="detail-item">
                <small>Klien</small>
                <strong>{{ $project->client->nama }}</strong>
            </div>

            <div class="detail-item">
                <small>Kategori</small>
                <strong>{{ $project->kategori }}</strong>
            </div>

            <div class="detail-item">
                <small>Budget Proyek</small>
                <strong>
                    Rp{{ number_format($project->budget_min, 0, ',', '.') }}
                    - Rp{{ number_format($project->budget_max, 0, ',', '.') }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Batas Lelang</small>
                <strong>
                    {{ $project->batas_lelang->format('d-m-Y') }}
                </strong>
            </div>

        </div>

    </section>

    {{-- PENAWARAN KHUSUS PEMILIK PROYEK --}}

    @if (
        Auth::user()->role === 'klien' &&
        $project->client_id === Auth::id()
    )

        <section class="panel">

            <h2 class="section-heading">Daftar Penawaran Developer</h2>

            @forelse ($project->bids as $bid)

                <div class="bid-card">

                    <div class="bid-header">
                        <h3>{{ $bid->developer->nama }}</h3>

                        @if ($bid->is_winner)
                            <span class="winner">Developer Terpilih</span>
                        @endif
                    </div>

                    <div class="bid-info">
                        <p>
                            <strong>Harga:</strong>
                            Rp{{ number_format($bid->harga, 0, ',', '.') }}
                        </p>

                        <p>
                            <strong>Durasi:</strong>
                            {{ $bid->durasi }} hari
                        </p>

                        <p><strong>Proposal:</strong></p>

                        <div class="proposal">
                            {{ $bid->proposal }}
                        </div>
                    </div>

                    @if ($project->status === 'terbuka')
                        <form
                            action="{{ route('bids.winner', [$project, $bid]) }}"
                            method="POST"
                            style="margin-top: 17px;"
                            onsubmit="return confirm('Yakin memilih developer ini sebagai pemenang?');"
                        >
                            @csrf

                            <button type="submit" class="button">
                                Pilih Developer
                            </button>
                        </form>
                    @endif

                </div>

            @empty
                <p class="empty">
                    Belum ada developer yang mengajukan penawaran.
                </p>
            @endforelse

        </section>

    @endif

    {{-- PENAWARAN KHUSUS DEVELOPER --}}

    @if (
        Auth::user()->role === 'developer' &&
        $project->status === 'terbuka' &&
        $project->batas_lelang >= today()
    )

        @php
            $myBid = $project->bids->firstWhere('developer_id', Auth::id());
        @endphp

        <section class="panel">

            <h2 class="section-heading">Penawaran Saya</h2>

            @if ($myBid)

                @if ($myBid->is_winner)
                    <div class="notice success">
                        Selamat! Anda terpilih sebagai developer proyek ini.
                    </div>
                @else
                    <p class="empty">
                        Penawaran Anda sudah dikirim dan sedang menunggu keputusan klien.
                    </p>
                @endif

                <p><strong>Harga:</strong>
                    Rp{{ number_format($myBid->harga, 0, ',', '.') }}
                </p>

                <p><strong>Durasi:</strong> {{ $myBid->durasi }} hari</p>

                <p><strong>Proposal:</strong></p>
                <div class="proposal">{{ $myBid->proposal }}</div>

            @else

                <p class="empty">
                    Ajukan penawaran untuk mendapatkan proyek ini.
                </p>

                <form action="{{ route('bids.store', $project) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Harga Penawaran (Rp)</label>
                        <input
                            type="number"
                            name="harga"
                            min="1"
                            value="{{ old('harga') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Durasi Pengerjaan (hari)</label>
                        <input
                            type="number"
                            name="durasi"
                            min="1"
                            value="{{ old('durasi') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Proposal</label>
                        <textarea
                            name="proposal"
                            minlength="20"
                            maxlength="5000"
                            required
                        >{{ old('proposal') }}</textarea>
                    </div>

                    <button type="submit" class="button">
                        Kirim Penawaran
                    </button>

                </form>

            @endif

        </section>

    @endif

    {{-- STATUS PEMENANG UNTUK DEVELOPER SETELAH PROYEK DITUTUP --}}

    @if (Auth::user()->role === 'developer' && $project->status === 'ditutup')

        @php
            $myBid = $project->bids->firstWhere('developer_id', Auth::id());
        @endphp

        @if ($myBid)
            <section class="panel">
                <h2 class="section-heading">Hasil Penawaran</h2>

                @if ($myBid->is_winner)
                    <div class="notice success">
                        Selamat! Anda terpilih sebagai developer proyek ini.
                    </div>
                @else
                    <div class="notice error">
                        Proyek telah ditutup dan developer lain telah dipilih.
                    </div>
                @endif
            </section>
        @endif

    @endif

    {{-- RATING KHUSUS KLIEN PEMILIK PROYEK --}}

    @if (
        Auth::user()->role === 'klien' &&
        $project->client_id === Auth::id() &&
        $project->status === 'ditutup' &&
        $project->bids->contains('is_winner', true)
    )

        <section class="panel">

            <h2 class="section-heading">Rating Developer Terpilih</h2>

            @if ($project->rating)

                <div class="rating-result">
                    <p>
                        <strong>Rating:</strong>
                        {{ $project->rating->rating }} / 5
                    </p>

                    <p>
                        <strong>Komentar:</strong>
                        {{ $project->rating->komentar ?? '-' }}
                    </p>
                </div>

            @else

                <p class="empty">
                    Berikan penilaian terhadap developer yang telah Anda pilih.
                </p>

                <form action="{{ route('ratings.store', $project) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Rating (1–5)</label>

                        <select name="rating" required>
                            <option value="">Pilih rating</option>
                            <option value="1">1 - Sangat Kurang</option>
                            <option value="2">2 - Kurang</option>
                            <option value="3">3 - Cukup</option>
                            <option value="4">4 - Baik</option>
                            <option value="5">5 - Sangat Baik</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Komentar (Opsional)</label>

                        <textarea
                            name="komentar"
                            maxlength="1000"
                            placeholder="Tuliskan pengalaman Anda bekerja sama dengan developer."
                        ></textarea>
                    </div>

                    <button type="submit" class="button">
                        Kirim Rating
                    </button>

                </form>

            @endif

        </section>

    @endif

</main>

</body>
</html>
