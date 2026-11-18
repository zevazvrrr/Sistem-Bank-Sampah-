<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        // Validasi input pencarian dan filter untuk keamanan (maks 100 karakter, tipe string)
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $search = trim((string) $request->query('search'));
        $status = $request->query('status');

        $query = Nasabah::with('user');

        // Parameter binding menggunakan Eloquent Query Builder untuk mencegah SQL Injection
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('no_telp', 'like', '%' . $search . '%')
                  ->orWhere('alamat', 'like', '%' . $search . '%')
                  ->orWhere('id_nasabah', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', '%' . $search . '%')
                         ->orWhere('email', 'like', '%' . $search . '%');
                  });
            });
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        // Paginasi 10 data per halaman dengan withQueryString() agar parameter pencarian tetap tersimpan
        $nasabahs = $query->orderBy('created_at', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        return view('admin.nasabah.index', compact('nasabahs'));
    }

    public function create()
    {
        return view('admin.nasabah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|min:3|max:50|unique:users,name',
            'password' => 'required|string|min:8',
            'no_telp'  => 'required|string|max:20',
            'alamat'   => 'nullable|string|max:255',
            'status'   => 'required|in:aktif,tidak_aktif',
        ]);

        $user = User::create([
            'name'     => $request->username,
            'email'    => $request->username . '@banksampah.local',
            'password' => Hash::make($request->password),
            'role'     => 'nasabah',
            'saldo'    => 0,
        ]);

        Nasabah::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
            'no_telp' => $request->no_telp,
            'alamat'  => $request->alamat,
            'status'  => $request->status,
        ]);

        return redirect()->route('admin.nasabah.index')->with('success', 'Data nasabah berhasil ditambahkan.');
    }

    public function show($id)
    {
        return redirect()->route('admin.nasabah.index');
    }

    public function edit($id)
    {
        $nasabah = Nasabah::findOrFail($id);
        return view('admin.nasabah.edit', compact('nasabah'));
    }

    public function update(Request $request, $id)
    {
        $nasabah = Nasabah::findOrFail($id);

        $request->validate([
            'nama'    => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'alamat'  => 'nullable|string|max:255',
            'status'  => 'required|in:aktif,tidak_aktif',
        ]);

        $nasabah->update([
            'nama'    => $request->nama,
            'no_telp' => $request->no_telp,
            'alamat'  => $request->alamat,
            'status'  => $request->status,
        ]);

        return redirect()->route('admin.nasabah.index')->with('success', 'Data nasabah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nasabah = Nasabah::findOrFail($id);
        if ($nasabah->user) {
            $nasabah->user->delete();
        } else {
            $nasabah->delete();
        }

        return redirect()->route('admin.nasabah.index')->with('success', 'Data nasabah berhasil dihapus.');
    }
}
