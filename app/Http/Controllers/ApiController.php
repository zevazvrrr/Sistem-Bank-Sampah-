<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shuttle;

class ApiController extends Controller
{
    // Mengambil seluruh data Shuttle
    public function index()
    {
        $data = Shuttle::all();

        return response()->json([
            'message' => 'Data Shuttle berhasil diambil',
            'data' => $data
        ], 200);
    }
}
