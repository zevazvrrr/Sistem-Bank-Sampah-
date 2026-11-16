<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shuttle;

class ShuttleApiController extends Controller
{
    /**
     * 1. GET ALL DATA (Modul 9)
     */
    public function index()
    {
        $data = Shuttle::all();
        return response()->json([
            'message' => 'Berhasil mengambil semua data',
            'data' => $data
        ], 200);
    }

    /**
     * 2. GET BY ID (Modul 9 - Error Handling 404)
     */
    public function show($id)
    {
        $data = Shuttle::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => 'Detail data ditemukan',
            'data' => $data
        ], 200);
    }

    /**
     * 3. POST / CREATE DATA WITH BEARER TOKEN (Modul 11)
     */
    public function store(Request $request)
    {
         //Validasi Bearer Token (Simulasi Modul 11)
         if ($request->bearerToken() !== 'TOKEN-RAHASIA-123') {
             return response()->json([
                 'message' => 'Unauthorized'
             ], 401);
         }

        $shuttle = Shuttle::create([
            'nama_armada'      => $request->nama_armada,
            'kapasitas'        => $request->kapasitas,
            'rute_operasional' => $request->rute_operasional,
            'status_aktif'     => $request->status_aktif ?? 1,
        ]);

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data'    => $shuttle
        ], 201);
    }
}