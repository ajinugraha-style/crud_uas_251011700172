<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Perabot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Tambah Data Perabot Rumah Tangga</h5>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.perabots.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="id_perabot" class="form-label">ID Perabot</label>
                                <input type="text" name="id_perabot" id="id_perabot" value="{{ old('id_perabot') }}"
                                       placeholder="Contoh: PRB-001" class="form-control @error('id_perabot') is-invalid @enderror" required>
                            </div>

                            <div class="mb-3">
                                <label for="nama_perabot" class="form-label">Nama Perabot</label>
                                <input type="text" name="nama_perabot" id="nama_perabot" value="{{ old('nama_perabot') }}"
                                       placeholder="Contoh: Meja Makan Kayu Jati" class="form-control @error('nama_perabot') is-invalid @enderror" required>
                            </div>

                            <div class="mb-3">
                                <label for="bahan" class="form-label">Bahan</label>
                                <input type="text" name="bahan" id="bahan" value="{{ old('bahan') }}"
                                       placeholder="Contoh: Kayu Jati Solid" class="form-control @error('bahan') is-invalid @enderror" required>
                            </div>

                            <div class="mb-3">
                                <label for="ukuran" class="form-label">Ukuran</label>
                                <input type="text" name="ukuran" id="ukuran" value="{{ old('ukuran') }}"
                                       placeholder="Contoh: 160 x 80 x 75 cm" class="form-control @error('ukuran') is-invalid @enderror" required>
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp)</label>
                                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" min="0"
                                       placeholder="Contoh: 2500000" class="form-control @error('harga') is-invalid @enderror" required>
                            </div>

                            <div class="mb-4">
                                <label for="gambar" class="form-label">Gambar</label>
                                <input type="file" name="gambar" id="gambar" accept="image/*"
                                       class="form-control @error('gambar') is-invalid @enderror" required>
                                <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</small>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.perabots.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>