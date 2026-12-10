<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $jenisSampah = JenisSampah::all();
        return view('admin.jenis_sampah.index', compact('jenisSampah'));
    }

    public function create()
    {
        return view('admin.jenis_sampah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:255|unique:jenis_sampah,nama',
            'harga_per_kg' => 'required|numeric|min:0|max:9999999999.99',
        ], [
            'nama.unique'      => 'Nama jenis sampah tersebut sudah terdaftar.',
            'harga_per_kg.max' => 'Harga per kg maksimal adalah Rp 9.999.999.999,99.',
        ]);

        JenisSampah::create($request->only('nama', 'harga_per_kg'));

        return redirect()->route('admin.jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function show(JenisSampah $jenisSampah)
    {
        return redirect()->route('admin.jenis-sampah.index');
    }

    public function edit(JenisSampah $jenisSampah)
    {
        return view('admin.jenis_sampah.edit', compact('jenisSampah'));
    }

    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $request->validate([
            'nama'         => 'required|string|max:255|unique:jenis_sampah,nama,' . $jenisSampah->id,
            'harga_per_kg' => 'required|numeric|min:0|max:9999999999.99',
        ], [
            'nama.unique'      => 'Nama jenis sampah tersebut sudah digunakan.',
            'harga_per_kg.max' => 'Harga per kg maksimal adalah Rp 9.999.999.999,99.',
        ]);

        $jenisSampah->update($request->only('nama', 'harga_per_kg'));

        return redirect()->route('admin.jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jenisSampah = JenisSampah::find($id);
        if (! $jenisSampah) {
            return redirect()->route('admin.jenis-sampah.index')
                ->with('error', 'Jenis sampah sudah dihapus atau tidak ditemukan.');
        }

        $jenisSampah->delete();

        return redirect()->route('admin.jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil dihapus.');
    }
}
