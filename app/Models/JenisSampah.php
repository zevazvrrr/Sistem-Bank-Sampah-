<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    use HasFactory;

    protected $table = 'jenis_sampah';

    protected $fillable = [
        'nama',
        'harga_per_kg',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'jenis_sampah_id');
    }
}
