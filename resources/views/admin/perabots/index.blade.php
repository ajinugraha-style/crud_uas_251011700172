<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Data Perabot Rumah Tangga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background-color: #1e2433;
            color: #cbd5e1;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 6px;
            padding: 10px 14px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #2c354b;
            color: #ffffff;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar d-none d-md-flex flex-column p-3">
            <div class="fw-bold text-white fs-5 px-2 py-2 mb-3 border-bottom border-secondary">
                SI UNPAM
            </div>
            <div class="text-uppercase small text-secondary px-2 mb-2">Menu</div>
            <ul class="nav flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.perabots.index') }}" class="nav-link active">Data Perabot</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.perabots.create') }}" class="nav-link">Tambah Perabot</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('home') }}" target="_blank" class="nav-link">Halaman Publik</a>
                </li>
            </ul>
            <div class="pt-3 border-top border-secondary small text-secondary px-2">
                User: <strong class="text-white">{{ auth()->user()->username }}</strong>
            </div>
        </aside>

        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-bold text-uppercase small text-muted">Dashboard</span>
                    <div class="small text-muted">Home &gt; Data Perabot Rumah Tangga</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Publik</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <h4 class="fw-bold mb-0">Data Perabot Rumah Tangga</h4>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.perabots.create') }}" class="btn btn-primary btn-sm px-3">Add Data</a>
                                <a href="{{ route('admin.perabots.pdf') }}" class="btn btn-secondary btn-sm px-3">PDF</a>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table id="tabel-perabot" class="table table-bordered table-striped align-middle w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>ID Perabot</th>
                                        <th>Gambar</th>
                                        <th>Nama Perabot</th>
                                        <th>Bahan</th>
                                        <th>Ukuran</th>
                                        <th>Harga</th>
                                        <th width="140">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($perabots as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->id_perabot }}</td>
                                            <td>
                                                @if ($item->gambar)
                                                    @php
                                                        $imgSrc = \Illuminate\Support\Str::startsWith($item->gambar, ['http://', 'https://'])
                                                            ? $item->gambar
                                                            : asset($item->gambar);
                                                    @endphp
                                                    <img src="{{ $imgSrc }}" alt="{{ $item->nama_perabot }}" width="60" height="60" style="object-fit: cover;" class="rounded">
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->nama_perabot }}</td>
                                            <td>{{ $item->bahan }}</td>
                                            <td>{{ $item->ukuran }}</td>
                                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                            <td>
                                                <a href="{{ route('admin.perabots.edit', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                <form action="{{ route('admin.perabots.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="bg-white border-top px-4 py-3 d-flex justify-content-between small text-muted">
                <span>&copy; {{ date('Y') }} Prodi Sistem Informasi</span>
                <span>Rekayasa Web | SI UNPAM</span>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#tabel-perabot').DataTable();
        });
    </script>
</body>
</html>