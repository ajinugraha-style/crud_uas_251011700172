<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perabot Rumah Tangga - Rekayasa Web | SI UNPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-wave {
            background: linear-gradient(120deg, #e0f2fe 0%, #dbeafe 45%, #e0e7ff 100%);
            border-bottom: 1px solid rgba(0, 0, 0, .06);
        }
        [data-bs-theme="dark"] .hero-wave {
            background: linear-gradient(120deg, #0f172a 0%, #1e293b 55%, #1e1b4b 100%);
        }
        .perabot-img {
            height: 210px;
            object-fit: cover;
        }
        .avatar-circle {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 12px 30px rgba(37, 99, 235, .18);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg border-bottom sticky-top bg-body">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                Perabot<span class="text-primary">.</span> <small class="text-muted fw-normal fs-6">| SI UNPAM</small>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublik">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPublik">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#katalog">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item">
                        <button type="button" id="btnTheme" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            Dark Mode
                        </button>
                    </li>
                    <li class="nav-item">
                        @auth
                            <a href="{{ route('admin.perabots.index') }}" class="btn btn-primary btn-sm px-3">Dashboard Admin</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3">Login</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-wave py-5">
        <div class="container py-3">
            <div class="row align-items-center g-4">
                <div class="col-md-4 text-center">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&q=80" alt="Perabot Rumah Tangga" class="avatar-circle">
                </div>
                <div class="col-md-8 text-center text-md-start">
                    <h1 class="display-5 fw-bold mb-1">Data Perabot Rumah Tangga</h1>
                    <p class="text-primary fw-semibold fs-5 mb-3">Katalog Produk, Bahan, Ukuran &amp; Harga</p>
                    <p class="text-muted mb-4">
                        Aplikasi web katalog publik dan manajemen data perabot rumah tangga berbasis Laravel, Bootstrap 5, jQuery DataTables, dan Export PDF.
                    </p>
                    <a href="#katalog" class="btn btn-primary px-4 py-2 fw-semibold">Lihat Katalog &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <main id="katalog" class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Daftar Perabot</h2>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                {{ $perabots->count() }} Item
            </span>
        </div>

        @if ($perabots->isEmpty())
            <div class="alert alert-info text-center">Belum ada data perabot rumah tangga yang ditampilkan.</div>
        @else
            <div class="row g-4">
                @foreach ($perabots as $item)
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm border-0">
                            @if ($item->gambar)
                                @php
                                    $imgSrc = \Illuminate\Support\Str::startsWith($item->gambar, ['http://', 'https://'])
                                        ? $item->gambar
                                        : asset($item->gambar);
                                @endphp
                                <img src="{{ $imgSrc }}" class="card-img-top perabot-img" alt="{{ $item->nama_perabot }}">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center perabot-img">
                                    Tidak Ada Gambar
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary align-self-start mb-2">ID: {{ $item->id_perabot }}</span>
                                <h5 class="card-title fw-bold">{{ $item->nama_perabot }}</h5>
                                <ul class="list-unstyled small text-muted mb-3">
                                    <li><strong>Bahan:</strong> {{ $item->bahan }}</li>
                                    <li><strong>Ukuran:</strong> {{ $item->ukuran }}</li>
                                </ul>
                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                    <span class="fs-5 fw-bold text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer id="tentang" class="border-top py-4 mt-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted gap-2">
            <span>Rekayasa Web | SI UNPAM</span>
            <span>UAS Praktikum Rekayasa Web - Data Perabot Rumah Tangga</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const btnTheme = document.getElementById('btnTheme');
        btnTheme.addEventListener('click', () => {
            const html = document.documentElement;
            const isDark = html.getAttribute('data-bs-theme') === 'dark';
            html.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
            btnTheme.textContent = isDark ? 'Dark Mode' : 'Light Mode';
        });
    </script>
</body>
</html>