<?php

namespace App\Http\Controllers;

use App\Models\Perabot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerabotController
{
    // Halaman Publik (tanpa login)
    public function publicIndex()
    {
        $perabots = Perabot::latest()->get();
        return view('public.index', compact('perabots'));
    }

    // Admin READ (daftar data + DataTables)
    public function index()
    {
        $perabots = Perabot::latest()->get();
        return view('admin.perabots.index', compact('perabots'));
    }

    // Admin CREATE (form tambah)
    public function create()
    {
        return view('admin.perabots.create');
    }

    // Admin STORE (simpan data + validasi + upload gambar)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_perabot'   => ['required', 'string', 'max:50', 'unique:perabots,id_perabot'],
            'gambar'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_perabot' => ['required', 'string', 'max:255'],
            'bahan'        => ['required', 'string', 'max:255'],
            'ukuran'       => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('perabots', 'public');
        }

        Perabot::create($validated);

        return redirect()->route('admin.perabots.index')
            ->with('success', 'Data perabot rumah tangga berhasil ditambahkan.');
    }

    // Admin EDIT (form edit)
    public function edit($id)
    {
        $perabot = Perabot::findOrFail($id);
        return view('admin.perabots.edit', compact('perabot'));
    }

    // Admin UPDATE (perbarui data + validasi + ganti gambar jika ada)
    public function update(Request $request, $id)
    {
        $perabot = Perabot::findOrFail($id);

        $validated = $request->validate([
            'id_perabot'   => ['required', 'string', 'max:50', 'unique:perabots,id_perabot,' . $perabot->id],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_perabot' => ['required', 'string', 'max:255'],
            'bahan'        => ['required', 'string', 'max:255'],
            'ukuran'       => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($perabot->gambar && Storage::disk('public')->exists($perabot->gambar)) {
                Storage::disk('public')->delete($perabot->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('perabots', 'public');
        }

        $perabot->update($validated);

        return redirect()->route('admin.perabots.index')
            ->with('success', 'Data perabot rumah tangga berhasil diperbarui.');
    }

    // Admin DELETE (hapus data + hapus file gambar)
    public function destroy($id)
    {
        $perabot = Perabot::findOrFail($id);

        if ($perabot->gambar && Storage::disk('public')->exists($perabot->gambar)) {
            Storage::disk('public')->delete($perabot->gambar);
        }

        $perabot->delete();

        return redirect()->route('admin.perabots.index')
            ->with('success', 'Data perabot rumah tangga berhasil dihapus.');
    }
    public function exportPdf()
    {
        $perabots = Perabot::latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.perabots.pdf', compact('perabots'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-perabot-rumah-tangga.pdf');
    }
}