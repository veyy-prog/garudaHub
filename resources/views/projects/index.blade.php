
<!-- NIM: 252410102034 (REVIETHA NUR HIDAYAH) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Proyek - Garuda Hub</title>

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
            --white: #ffffff;
            --text: #202b38;
            --muted: #788493;
            --border: #e2e6eb;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
        }

        .navbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.5px;
        }

        .brand span {
            color: var(--blue);
        }

        .nav-link {
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
        }

        .nav-link:hover {
            color: var(--navy);
        }

        .container {
            width: 88%;
            max-width: 1100px;
            margin: 48px auto 70px;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 24px;
        }

        .breadcrumb a {
            color: var(--blue);
            text-decoration: none;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 29px;
            color: var(--navy);
            letter-spacing: -0.8px;
            margin-bottom: 7px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 14px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 18px;
            background: var(--navy);
            border: 1px solid var(--navy);
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            font-family: inherit;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .btn:hover {
            background: var(--blue);
            border-color: var(--blue);
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 22px;
            font-size: 13px;
            background: #edf6ef;
            color: #28633a;
            border: 1px solid #d1e6d5;
        }

        .project-count {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 15px;
        }

        .project-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .project-card {
            background: white;
            border: 1px solid var(--border);
            padding: 25px;
            display: flex;
            flex-direction: column;
        }

        .project-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .category {
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .status {
            font-size: 11px;
            padding: 4px 9px;
            border: 1px solid var(--border);
            color: var(--muted);
        }

        .status-open {
            background: #edf6ef;
            color: #28633a;
            border-color: #d1e6d5;
        }

        .status-closed {
            background: #f2f3f5;
            color: #68717d;
        }

        .project-card h2 {
            font-size: 18px;
            font-weight: 650;
            color: var(--navy);
            margin-bottom: 9px;
        }

        .description {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .project-info {
            border-top: 1px solid var(--border);
            padding-top: 17px;
            margin-top: auto;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
            font-size: 12px;
        }

        .info-row span:first-child {
            color: var(--muted);
        }

        .info-row span:last-child {
            color: var(--text);
            font-weight: 600;
            text-align: right;
        }

        .project-footer {
            border-top: 1px solid var(--border);
            padding-top: 17px;
            margin-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .client-name {
            font-size: 12px;
            color: var(--muted);
        }

        .detail-link {
            font-size: 12px;
            font-weight: 600;
            color: var(--blue);
            text-decoration: none;
            white-space: nowrap;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            background: white;
            border: 1px solid var(--border);
            padding: 55px 25px;
            text-align: center;
        }

        .empty-state h2 {
            color: var(--navy);
            font-size: 19px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 20px;
        }

        footer {
            border-top: 1px solid var(--border);
            padding: 24px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 0 6%;
            }

            .container {
                width: 90%;
                margin: 32px auto;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .project-list {
                grid-template-columns: 1fr;
            }

            .page-header .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">GARUDA <span>HUB</span></div>

    <a href="{{ route('home') }}" class="nav-link">
        Kembali ke Beranda
    </a>
</nav>

<main class="container">

    <div class="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        / Daftar Proyek
    </div>

    <section class="page-header">
        <div>
            <h1>Daftar Proyek</h1>
            <p>
                Temukan proyek dan peluang kerja yang tersedia
                di Garuda Hub.
            </p>
        </div>

        @if (auth()->user()->role === 'klien')
            <a href="{{ route('projects.create') }}" class="btn">
                Buat Proyek Baru
            </a>
        @endif
    </section>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($projects->count() > 0)

        <div class="project-count">
            Menampilkan {{ $projects->count() }} proyek
        </div>

        <div class="project-list">

            @foreach ($projects as $project)

                <article class="project-card">

                    <div class="project-top">
                        <span class="category">
                            {{ $project->kategori }}
                        </span>

                        <span class="status
                            {{ $project->status === 'terbuka' ? 'status-open' : 'status-closed' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>

                    <h2>{{ $project->judul }}</h2>

                    <p class="description">
                        {{ \Illuminate\Support\Str::limit($project->deskripsi, 150) }}
                    </p>

                    <div class="project-info">

                        <div class="info-row">
                            <span>Budget</span>
                            <span>
                                Rp{{ number_format($project->budget_min, 0, ',', '.') }}
                                -
                                Rp{{ number_format($project->budget_max, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span>Batas lelang</span>
                            <span>
                                {{ $project->batas_lelang->format('d-m-Y') }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span>Klien</span>
                            <span>{{ $project->client->nama }}</span>
                        </div>

                    </div>

                    <div class="project-footer">
                        <span class="client-name">
                            {{ $project->bids->count() }} penawaran
                        </span>

                        <a href="{{ route('projects.show', $project) }}"
                           class="detail-link">
                            Lihat Detail
                        </a>
                    </div>

                </article>

            @endforeach

        </div>

    @else

        <section class="empty-state">
            <h2>Belum Ada Proyek</h2>
            <p>
                Saat ini belum ada proyek yang tersedia.
                Silakan periksa kembali nanti.
            </p>

            @if (auth()->user()->role === 'klien')
                <a href="{{ route('projects.create') }}" class="btn">
                    Buat Proyek Pertama
                </a>
            @endif
        </section>

    @endif

</main>

<footer>
    &copy; {{ date('Y') }} Garuda Hub. All rights reserved.
</footer>

</body>
</html>
