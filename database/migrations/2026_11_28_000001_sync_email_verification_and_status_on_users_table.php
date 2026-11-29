<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menyelaraskan data akun existing agar akun aktif yang sudah ada tetap terverifikasi
     * tanpa menghapus atau mengubah relasi data pengguna.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('email_verified_at')
            ->where('status', 'aktif')
            ->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        // Tidak membatalkan verifikasi email akun existing agar akses tidak terputus.
    }
};
