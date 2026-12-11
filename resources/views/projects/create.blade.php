
<!-- NIM: 252410102034 (REVIETHA NUR HIDAYAH) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Proyek - Garuda Hub</title>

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
            --danger: #a33b3b;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont,
                "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Navigation */

        .navbar {
            height: 70px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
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

        .nav-link:hover {
            color: var(--navy);
        }

        /* Main */

        .container {
            width: 88%;
            max-width: 820px;
            margin: 48px auto 65px;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 24px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: var(--blue);
        }

        .page-heading {
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-size: 29px;
            font-weight: 650;
            letter-spacing: -0.8px;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        /* Form */

        .form-card {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 34px;
        }

        .form-section {
            margin-bottom: 27px;
        }

        .form-section h2 {
            font-size: 16px;
            font-weight: 650;
            color: var(--navy);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 7px;
        }

        .required {
            color: var(--danger);
        }

        input,
        textarea,
        select {
            display: block;
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            border-radius: 3px;
            outline: none;
            transition: border-color .2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--blue);
        }

        input::placeholder,
        textarea::placeholder {
            color: #a0a9b3;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
            line-height: 1.7;
        }

        .form-hint {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 6px;
        }

        .budget-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 28px 0;
        }

        /* Validation */

        .error-list {
            background: #fff4f4;
            border: 1px solid #efd2d2;
            color: var(--danger);
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .error-list ul {
            padding-left: 19px;
            margin-top: 6px;
        }

        /* Actions */

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid var(--border);
            padding-top: 23px;
            margin-top: 28px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 20px;
            border: 1px solid var(--navy);
            background: var(--navy);
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border-radius: 3px;
            transition: background .2s;
        }

        .btn:hover {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-secondary {
            background: white;
            color: var(--navy);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #f1f3f5;
            border-color: #cbd3dc;
        }

        /* Footer */

        footer {
            background: white;
            border-top: 1px solid var(--border);
            padding: 23px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        /* Responsive */

        @media (max-width: 600px) {
            .navbar {
                padding: 0 6%;
                height: 65px;
            }

            .container {
                width: 90%;
                margin: 32px auto 45px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .form-card {
                padding: 22px;
            }

            .budget-group {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">GARUDA <span>HUB</span></div>

    <a href="{{ route('projects.index') }}" class="nav-link">
        Kembali ke daftar proyek
    </a>
</nav>

<main class="container">

    <div class="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        / <a href="{{ route('projects.index') }}">Proyek</a>
        / Buat Proyek
    </div>

    <header class="page-heading">
        <h1>Buat Proyek Baru</h1>
        <p>
            Masukkan informasi proyek yang ingin Anda tawarkan
            kepada developer.
        </p>
    </header>

    @if ($errors->any())
        <div class="error-list">
            <strong>Terjadi kesalahan pada pengisian formulir:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="form-card">

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <div class="form-section">
                <h2>Informasi Proyek</h2>

                <div class="form-group">
                    <label for="judul">
                        Judul Proyek <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul') }}"
                        placeholder="Contoh: Pembuatan Website E-Commerce"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kategori">
                        Kategori <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="kategori"
                        name="kategori"
                        value="{{ old('kategori') }}"
                        placeholder="Contoh: Web Development"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="deskripsi">
                        Deskripsi Proyek <span class="required">*</span>
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        placeholder="Jelaskan kebutuhan dan ruang lingkup proyek..."
                        required
                    >{{ old('deskripsi') }}</textarea>

                    <span class="form-hint">
                        Jelaskan kebutuhan proyek secara rinci agar developer
                        dapat memahami pekerjaan yang ditawarkan.
                    </span>
                </div>
            </div>

            <hr class="divider">

            <div class="form-section">
                <h2>Anggaran Proyek</h2>

                <div class="budget-group">

                    <div class="form-group">
                        <label for="budget_min">
                            Budget Minimum (Rp)
                            <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            id="budget_min"
                            name="budget_min"
                            min="1"
                            value="{{ old('budget_min') }}"
                            placeholder="1000000"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="budget_max">
                            Budget Maksimum (Rp)
                            <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            id="budget_max"
                            name="budget_max"
                            min="1"
                            value="{{ old('budget_max') }}"
                            placeholder="5000000"
                            required
                        >
                    </div>

                </div>
            </div>

            <hr class="divider">

            <div class="form-section">
                <h2>Jadwal Proyek</h2>

                <div class="form-group">
                    <label for="batas_lelang">
                        Batas Pengajuan Penawaran
                        <span class="required">*</span>
                    </label>

                    <input
                        type="date"
                        id="batas_lelang"
                        name="batas_lelang"
                        value="{{ old('batas_lelang') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >

                    <span class="form-hint">
                        Tentukan tanggal terakhir developer dapat
                        mengajukan penawaran.
                    </span>
                </div>
            </div>

            <div class="form-actions">

                <a
                    href="{{ route('projects.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

                <button type="submit" class="btn">
                    Simpan Proyek
                </button>

            </div>

        </form>

    </section>

</main>

<footer>
    &copy; {{ date('Y') }} Garuda Hub. All rights reserved.
</footer>

</body>
</html>
