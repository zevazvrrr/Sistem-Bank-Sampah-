<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    // 1. Tampilkan data nasabah + Fitur Filter & Search
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $query = Nasabah::query();

        // Filter berdasarkan Status (Aktif / Tidak Aktif)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search berdasarkan Nama atau No Telp dengan parameter binding
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('no_telp', 'like', '%' . $search . '%')
                  ->orWhere('id_nasabah', 'like', '%' . $search . '%');
            });
        }

        // memunculkan 5 data per halaman dengan withQueryString()
        $nasabah = $query->orderBy('id_nasabah', 'desc')->paginate(5)->withQueryString();

        return view('kelola_nasabah', compact('nasabah'));
    }

    // 2. Tambah Nasabah Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        Nasabah::create($validated + ['status' => 'aktif']);

        return redirect()->back()->with('success', 'Nasabah berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $nasabah = Nasabah::findOrFail($id);
        $nasabah->update($validated);

        return redirect()->route('nasabah.index')->with('success', 'Data nasabah berhasil diperbarui!');
    }

    // 3. Ubah Status Nasabah (Aktif / Tidak Aktif)
    public function updateStatus($id, $status)
    {
        $nasabah = Nasabah::findOrFail($id);
        $nasabah->update(['status' => $status]);

        return redirect()->back()->with('success', 'Status nasabah berhasil diperbarui!');
    }

    // 4. Hapus Nasabah
    public function destroy($id)
    {
        $nasabah = Nasabah::findOrFail($id);
        $nasabah->delete();

        return redirect()->back()->with('success', 'Data nasabah berhasil dihapus!');
    }
}
