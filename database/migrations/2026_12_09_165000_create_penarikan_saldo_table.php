<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('penarikan_saldo')) {
            return;
        }

        Schema::create('penarikan_saldo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('kode_penarikan', 30)->unique();
            $table->decimal('jumlah', 14, 2);
            $table->string('metode', 20)->default('tunai');
            $table->string('keterangan', 255)->nullable();
            $table->enum('status', ['berhasil', 'gagal'])->default('berhasil');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penarikan_saldo');
    }
};
