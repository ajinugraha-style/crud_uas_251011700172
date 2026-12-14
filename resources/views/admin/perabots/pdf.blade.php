<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Perabot Rumah Tangga</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.sub { text-align: center; margin-top: 0; margin-bottom: 16px; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; vertical-align: middle; }
        th { background-color: #222; color: #fff; }
        img.thumb { width: 55px; height: 55px; object-fit: cover; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PERABOT RUMAH TANGGA</h2>
    <p class="sub">Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="35">No</th>
                <th width="90">ID Perabot</th>
                <th class="text-center" width="70">Gambar</th>
                <th>Nama Perabot</th>
                <th>Bahan</th>
                <th>Ukuran</th>
                <th class="text-end" width="110">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($perabots as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $item->id_perabot }}</td>
                    <td class="text-center">
                        @if ($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                            <img src="{{ public_path('storage/' . $item->gambar) }}" class="thumb" alt="{{ $item->nama_perabot }}">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->nama_perabot }}</td>
                    <td>{{ $item->bahan }}</td>
                    <td>{{ $item->ukuran }}</td>
                    <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data perabot rumah tangga.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>