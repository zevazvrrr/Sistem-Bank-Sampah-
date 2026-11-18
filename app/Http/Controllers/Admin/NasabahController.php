<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NasabahController extends Controller
{
    public function index()
    {
        $nasabahs = Nasabah::with('user')->orderBy('created_at', 'desc')->get();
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
