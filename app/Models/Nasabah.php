<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    use HasFactory;

    protected $table = 'nasabah';
    protected $primaryKey = 'id_nasabah';

    protected $fillable = [
        'user_id',
        'nama',
        'no_telp',
        'alamat',
        'status',
    ];

    // Relasi: nasabah dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}